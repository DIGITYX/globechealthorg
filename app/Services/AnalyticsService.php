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
            // Students with no enrollment number yet are NOT dropped. A centre's
            // admission is an admission the day it is entered; leaving those rows
            // out made a whole intake disappear from "Admissions by month"
            // (fourteen July-2026 students showed the month as empty). They are
            // counted separately instead, and drawn as their own bar, so the month
            // is visible without the enrolled figures overstating anything.
            $q = DB::table($table);
            if ($centre !== null) {
                $q->where($instCol, $centre);
            }
            $cols[] = $enrollCol . ' as _enroll';
            try {
                foreach ($q->get($cols) as $r) {
                    $adm = null;
                    try {
                        $adm = PortalAccess::admissionFromRow($source, $r);
                    } catch (Throwable $e) {
                    }
                    $enrolled = trim((string) ($r->_enroll ?? '')) !== '';
                    if (!$enrolled) {
                        $this->awaitingEnrollment[$source] = ($this->awaitingEnrollment[$source] ?? 0) + 1;
                    }
                    $rows[] = [
                        'source' => $source, 'channel' => $channel,
                        'enrolled' => $enrolled,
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
        // ...and they run to the last admission on record, not to this month. A
        // batch that starts later in the year is already entered, and stopping
        // the axis at today would hide it exactly the way the missing intake was
        // hidden. The period figures beside the charts still end at this month.
        $last = $students->pluck('month')->filter()->max();
        $chartEnd = $last
            ? Carbon::createFromFormat('Y-m-d', $last . '-01', 'Asia/Kolkata')->startOfMonth()
            : $end->copy();
        if ($chartEnd->lt($end)) {
            $chartEnd = $end->copy();
        }
        $chartLabels = [];
        for ($m = $chartStart->copy(); $m->lte($chartEnd); $m->addMonth()) {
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
        // Enrolled students drive every figure that existed before, so no number
        // on the dashboard changes. The ones still waiting for an enrollment
        // number get their own series beside them.
        $enrolled = $students->where('enrolled', true);
        $waiting = $students->where('enrolled', false);
        $byMonth = $enrolled->whereNotNull('month')->countBy('month');
        $byMonthWaiting = $waiting->whereNotNull('month')->countBy('month');
        $inRange = $enrolled->filter(fn ($s) => $s['month'] && isset($labels[$s['month']]));
        $prevStart = $start->copy()->subMonths($months)->format('Y-m');
        $prev = $enrolled->filter(fn ($s) => $s['month'] && $s['month'] >= $prevStart && $s['month'] < $start->format('Y-m'))->count();

        $out = [
            'labels' => array_values($chartLabels),
            'admissions' => array_map(fn ($k) => (int) ($byMonth[$k] ?? 0), array_keys($chartLabels)),
            'admissions_waiting' => array_map(fn ($k) => (int) ($byMonthWaiting[$k] ?? 0), array_keys($chartLabels)),
            'kpi' => [
                'students' => $enrolled->count(),
                'admitted_in_period' => $inRange->count(),
                'admitted_prev_period' => $prev,
                'courses_running' => $enrolled->pluck('course')->unique()->count(),
                'centres_active' => $enrolled->where('channel', 'centre')->pluck('centre')->unique()->count(),
            ],
            'by_course' => $this->top($inRange->isEmpty() ? $enrolled : $inRange, 'course', 10),
            'by_centre' => $this->top($inRange->isEmpty() ? $enrolled : $inRange, 'centre', 10),
            'by_channel' => $enrolled->countBy('channel')->mapWithKeys(fn ($n, $k) => [self::CHANNEL_LABELS[$k] ?? $k => $n])->all(),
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
