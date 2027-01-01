<?php

namespace App\Services;

use App\Support\PortalAccess;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Numbers for the analytics dashboards (admin: everything; study centre:
 * only its own students). Student counts cover all seven student tables;
 * the admission month comes from the batch month / session of each record
 * (PortalAccess), not from the import date.
 */
class AnalyticsService
{
    public const CHANNEL_LABELS = ['centre' => 'Study centres', 'head_office' => 'Head office', 'online' => 'Online admission'];

    /**
     * Students entered but not yet given an enrollment number. They are left
     * out of every count below (no enrollment number, not yet enrolled), which
     * once made a whole intake look like it never happened: in December 2026
     * fourteen July-batch students sat here and July showed as an empty month.
     * So the number is carried to the dashboard and shown, never just dropped.
     *
     * @var array<string, int> source => rows skipped
     */
    private array $awaitingEnrollment = [];

    /** One row per student: source, course, centre, channel, admission (Y-m). */
    public function students(?string $centre = null): array
    {
        $rows = [];
        $this->awaitingEnrollment = [];
        foreach (ExamModeService::SOURCES as $source => [$table, $enrollCol, , $instCol, $channel]) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            [$courseCol] = ExamModeService::COURSE_COLS[$source];
            $cols = array_unique(array_merge([$courseCol . ' as _course', $instCol . ' as _centre'], PortalAccess::columns($source)));
            $q = DB::table($table)->whereNotNull($enrollCol)->where($enrollCol, '!=', '');
            if ($centre !== null) {
                $q->where($instCol, $centre);
            }
            try {
                $waiting = DB::table($table)
                    ->where(fn ($w) => $w->whereNull($enrollCol)->orWhere($enrollCol, ''))
                    ->when($centre !== null, fn ($w) => $w->where($instCol, $centre))
                    ->count();
                if ($waiting > 0) {
                    $this->awaitingEnrollment[$source] = $waiting;
                }
            } catch (Throwable $e) {
                report($e);
            }
            try {
                foreach ($q->get($cols) as $r) {
                    $adm = null;
                    try {
                        $adm = PortalAccess::admissionFromRow($source, $r);
                    } catch (Throwable $e) {
                    }
                    $rows[] = [
                        'source' => $source, 'channel' => $channel,
                        'course' => trim((string) $r->_course) ?: 'Unknown',
                        'centre' => trim((string) $r->_centre) ?: 'Head office',
                        'month' => $adm ? $adm->format('Y-m') : null,
                    ];
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $rows;
    }

    /** Everything the dashboard draws. The month charts always cover every month
     *  on record; $months narrows only the "in period" figures beside them. */
    public function dashboard(int $months, ?string $centre = null): array
    {
        $students = collect($this->students($centre));
        $end = Carbon::now('Asia/Kolkata')->startOfMonth();

        // The month charts start at the first admission on record, whatever the
        // period filter says, so no intake is ever simply missing from them.
        $first = $students->pluck('month')->filter()->min();
        $chartStart = $first
            ? Carbon::createFromFormat('Y-m-d', $first . '-01', 'Asia/Kolkata')->startOfMonth()
            : $end->copy();
        if ($chartStart->gt($end)) {
            $chartStart = $end->copy();
        }
        $chartLabels = [];
        for ($m = $chartStart->copy(); $m->lte($end); $m->addMonth()) {
            $chartLabels[$m->format('Y-m')] = $m->format('M y');
        }

        // The period window, for the figures only.
        if ($months < 1) {
            $start = $chartStart->copy();
            $months = $start->diffInMonths($end) + 1;
        } else {
            $start = $end->copy()->subMonths($months - 1);
        }
        $labels = [];
        for ($m = $start->copy(); $m->lte($end); $m->addMonth()) {
            $labels[$m->format('Y-m')] = $m->format('M y');
        }
        $byMonth = $students->whereNotNull('month')->countBy('month');
        $inRange = $students->filter(fn ($s) => $s['month'] && isset($labels[$s['month']]));
        $prevStart = $start->copy()->subMonths($months)->format('Y-m');
        $prev = $students->filter(fn ($s) => $s['month'] && $s['month'] >= $prevStart && $s['month'] < $start->format('Y-m'))->count();

        $out = [
            'labels' => array_values($chartLabels),
            'admissions' => array_map(fn ($k) => (int) ($byMonth[$k] ?? 0), array_keys($chartLabels)),
            'kpi' => [
                'students' => $students->count(),
                'admitted_in_period' => $inRange->count(),
                'admitted_prev_period' => $prev,
                'courses_running' => $students->pluck('course')->unique()->count(),
                'centres_active' => $students->where('channel', 'centre')->pluck('centre')->unique()->count(),
            ],
            'by_course' => $this->top($inRange->isEmpty() ? $students : $inRange, 'course', 10),
            'by_centre' => $this->top($inRange->isEmpty() ? $students : $inRange, 'centre', 10),
            'by_channel' => $students->countBy('channel')->mapWithKeys(fn ($n, $k) => [self::CHANNEL_LABELS[$k] ?? $k => $n])->all(),
            'awaiting_enrollment' => array_sum($this->awaitingEnrollment),
            'awaiting_enrollment_by_source' => $this->awaitingEnrollment,
        ];

        if ($centre === null) {
            $out += $this->adminExtras($chartLabels, $chartStart);
        }

        return $out;
    }

    private function top($rows, string $key, int $n): array
    {
        $c = collect($rows)->countBy($key)->sortDesc();
        $top = $c->take($n);
        if ($c->count() > $n) {
            $top['Others'] = $c->slice($n)->sum();
        }

        return $top->all();
    }

    /** Head-office only: visitors, wallet money, documents, LMS and online classes. */
    private function adminExtras(array $labels, Carbon $start): array
    {
        $keys = array_keys($labels);
        $from = $start->copy()->tz('UTC');
        $monthly = function (string $table, string $dateCol, ?callable $scope = null, string $agg = 'COUNT(*)') use ($keys, $from) {
            if (!Schema::hasTable($table)) {
                return array_fill(0, count($keys), 0);
            }
            $q = DB::table($table)->where($dateCol, '>=', $from)
                ->selectRaw("DATE_FORMAT($dateCol, '%Y-%m') as ym, $agg as v")->groupBy('ym');
            if ($scope) {
                $scope($q);
            }
            $m = $q->pluck('v', 'ym');

            return array_map(fn ($k) => round((float) ($m[$k] ?? 0), 2), $keys);
        };

        // Documents issued: the ID cards and other files the document service
        // logs, PLUS the marksheets the office actually approved in the old and
        // 22-26 sections. Counting only student_documents showed 53 against
        // 1,575 approved marksheets, which is why the figure looked wrong.
        //
        // A marksheet counts in the month it was ISSUED to the student, which is
        // what date_of_issue records, not the month the office happened to key it
        // in. Those two are far apart here: 1,400 marksheets going back to 2015
        // were entered on one day in September 2026, so approved_at put the whole
        // history into a single bar and left every earlier month empty.
        // approved_at is the fallback for the few rows with no issue date.
        $marksheetMonthly = function (string $table) use ($keys) {
            if (!Schema::hasTable($table)) {
                return array_fill(0, count($keys), 0);
            }
            $ym = "LEFT(COALESCE(NULLIF(`date_of_issue`, ''), DATE_FORMAT(`approved_at`, '%Y-%m-%d')), 7)";
            $m = DB::table($table)->where('marksheet_status', 'approved')
                ->selectRaw("$ym as ym, COUNT(*) as v")->groupBy('ym')->pluck('v', 'ym');

            return array_map(fn ($k) => (int) ($m[$k] ?? 0), $keys);
        };
        $documents = $monthly('student_documents', 'created_at');
        foreach (['old_marksheet_semesters', 'old_marksheet_semesters_22_26', 'marksheet_semesters'] as $table) {
            foreach ($marksheetMonthly($table) as $i => $n) {
                $documents[$i] += $n;
            }
        }
        $marksheets = 0;
        foreach (['old_marksheet_semesters', 'old_marksheet_semesters_22_26', 'marksheet_semesters'] as $table) {
            if (Schema::hasTable($table)) {
                $marksheets += DB::table($table)->where('marksheet_status', 'approved')->count();
            }
        }

        $days = [];
        $since = Carbon::now('Asia/Kolkata')->subDays(29)->startOfDay();
        $v = Schema::hasTable('visitor_logs')
            ? DB::table('visitor_logs')->where('created_at', '>=', $since)->selectRaw('DATE(created_at) as d, COUNT(*) as n')->groupBy('d')->pluck('n', 'd')
            : collect();
        for ($d = $since->copy(); $d->lte(Carbon::now('Asia/Kolkata')); $d->addDay()) {
            $days[$d->format('d M')] = (int) ($v[$d->toDateString()] ?? 0);
        }

        return [
            'visitors_30d' => $days,
            'wallet_credit' => $monthly('wallet_transactions', 'created_at', fn ($q) => $q->where('type', 'credit'), 'SUM(amount)'),
            'wallet_debit' => $monthly('wallet_transactions', 'created_at', fn ($q) => $q->where('type', 'debit'), 'SUM(amount)'),
            'fees_collected' => $monthly('erp_receipts', 'paid_on', fn ($q) => $q->whereNull('cancelled_at'), 'SUM(amount)'),
            'documents' => $documents,
            'extra_kpi' => [
                'wallet_balance' => Schema::hasTable('institute_wallets') ? (float) DB::table('institute_wallets')->sum('balance') : 0,
                'documents_issued' => (Schema::hasTable('student_documents') ? DB::table('student_documents')->count() : 0) + $marksheets,
                'marksheets_approved' => $marksheets,
                'lms_learners_30d' => Schema::hasTable('lms_progress') ? DB::table('lms_progress')->where('last_opened_at', '>=', now('UTC')->subDays(30))->distinct()->count(DB::raw("CONCAT(student_source,'|',enrollment_no)")) : 0,
                'class_joins_30d' => Schema::hasTable('online_class_attendance') ? DB::table('online_class_attendance')->where('first_joined_at', '>=', now('UTC')->subDays(30))->count() : 0,
                'exam_attempts_30d' => Schema::hasTable('exam_attempts') ? DB::table('exam_attempts')->where('created_at', '>=', now('UTC')->subDays(30))->count() : 0,
                'visitors_30d' => array_sum($days),
            ],
        ];
    }
}
