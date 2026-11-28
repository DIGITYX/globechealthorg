<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Services\FeeService;
use App\Support\LeadService;
use App\Support\PortalAccess;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * ERP MIS dashboard: one page with the numbers of every module (students,
 * money, admissions CRM, staff, learning, exams, classes) and a 12-month trend.
 * Read only. Figures are cached for 10 minutes (?fresh=1 recalculates).
 */
class ErpMisController extends Controller
{
    private const TZ = 'Asia/Kolkata';

    public function __construct(private FeeService $fees)
    {
    }

    public function index()
    {
        ErpFeeController::actor();
        if (request()->boolean('fresh')) {
            Cache::forget('erp-mis');
        }
        $data = Cache::remember('erp-mis', now()->addMinutes(10), fn () => $this->build());

        return view('erp.mis', $data + ['actor' => ErpFeeController::actor()]);
    }

    private function build(): array
    {
        $today = Carbon::today(self::TZ);
        $monthStart = $today->copy()->startOfMonth();
        $fyStart = Carbon::create($today->month >= 4 ? $today->year : $today->year - 1, 4, 1, 0, 0, 0, self::TZ);
        $months = collect(range(11, 0))->map(fn ($i) => $monthStart->copy()->subMonths($i));
        $from = $months->first();
        $keys = $months->map(fn ($m) => $m->format('Y-m'))->all();
        $zero = array_fill_keys($keys, 0.0);

        // ---------------- money (same sources as the income & expense report)
        $receipts = $this->monthly(DB::table('erp_receipts')->whereNull('cancelled_at'), 'paid_on', 'amount', $from, $zero);
        $activations = $this->monthly(DB::table('portal_activations')->where('status', 'approved'), 'actioned_at', 'amount', $from, $zero, true);
        $otherIn = $this->monthly(DB::table('erp_finance_entries')->whereNull('voided_at')->where('direction', 'in'), 'entry_date', 'amount', $from, $zero);
        $out = $this->monthly(DB::table('erp_finance_entries')->whereNull('voided_at')->where('direction', 'out'), 'entry_date', 'amount', $from, $zero);
        $income = array_map(fn ($k) => $receipts[$k] + $activations[$k] + $otherIn[$k], array_combine($keys, $keys));
        $thisKey = $monthStart->format('Y-m');
        $fySum = function ($q, string $col, bool $utc = false) use ($fyStart) {
            return (float) $q->where($col, '>=', $utc ? $fyStart->copy()->utc() : $fyStart->toDateString())->sum('amount');
        };
        $fyIncome = $fySum(DB::table('erp_receipts')->whereNull('cancelled_at'), 'paid_on')
            + $fySum(DB::table('portal_activations')->where('status', 'approved'), 'actioned_at', true)
            + $fySum(DB::table('erp_finance_entries')->whereNull('voided_at')->where('direction', 'in'), 'entry_date');
        $fyOut = $fySum(DB::table('erp_finance_entries')->whereNull('voided_at')->where('direction', 'out'), 'entry_date');
        $outstanding = $overdue = 0.0;
        $overdueStudents = 0;
        foreach (DB::table('erp_fee_accounts')->whereNull('institute_id')->get() as $a) {
            $s = $this->fees->summary($a);
            $outstanding += max(0, $s['balance']);
            $overdue += $s['overdue'];
            $overdueStudents += $s['overdue'] > 0 ? 1 : 0;
        }
        $topCosts = DB::table('erp_finance_entries as e')->join('erp_finance_categories as c', 'c.id', '=', 'e.erp_finance_category_id')
            ->whereNull('e.voided_at')->where('e.direction', 'out')->where('e.entry_date', '>=', $fyStart->toDateString())
            ->groupBy('c.name')->orderByDesc(DB::raw('SUM(e.amount)'))->limit(5)->get(['c.name', DB::raw('SUM(e.amount) total')]);

        // ---------------- students
        $newStudents = $zero;
        $bySource = [];
        $totalStudents = 0;
        foreach (ExamModeService::SOURCES as $source => [$table, $enrollCol]) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $n = DB::table($table)->whereNotNull($enrollCol)->where($enrollCol, '!=', '')->count();
            $totalStudents += $n;
            $label = ExamModeService::SOURCE_LABELS[$source] ?? $source;
            $bySource[$label] = ($bySource[$label] ?? 0) + $n;
            if (Schema::hasColumn($table, 'created_at')) {
                foreach (DB::table($table)->where('created_at', '>=', $from->copy()->utc())->selectRaw("DATE_FORMAT(created_at, '%Y-%m') ym, COUNT(*) n")->groupBy('ym')->pluck('n', 'ym') as $ym => $c) {
                    if (isset($newStudents[$ym])) {
                        $newStudents[$ym] += (int) $c;
                    }
                }
            }
        }
        $portal = PortalAccess::bulk();
        $portalStats = [
            'open' => $portal->where('active', true)->count(),
            'closed' => $portal->where('active', false)->count(),
            'soon' => $portal->filter(fn ($s) => $s['active'] && $s['days_left'] !== null && $s['days_left'] <= 30)->count(),
            'waiting' => DB::table('portal_activations')->where('status', 'pending')->count(),
        ];

        // ---------------- admissions CRM
        $stageCounts = DB::table('erp_leads')->whereNull('institute_id')->groupBy('stage')->pluck(DB::raw('COUNT(*)'), 'stage');
        $leadsMonth = $this->monthly(DB::table('erp_leads')->whereNull('institute_id'), 'created_at', null, $from, $zero, true);
        $admittedMonth = $this->monthly(DB::table('erp_leads')->whereNull('institute_id')->where('stage', 'admitted'), 'stage_changed_at', null, $from, $zero, true);
        $crm = [
            'stages' => collect(LeadService::STAGES)->map(fn ($l, $k) => ['label' => $l, 'n' => (int) ($stageCounts[$k] ?? 0)])->all(),
            'total' => (int) $stageCounts->sum(),
            'followups_due' => DB::table('erp_leads')->whereNull('institute_id')->whereNotIn('stage', ['admitted', 'lost'])->whereNotNull('next_followup_at')->where('next_followup_at', '<=', now('UTC'))->count(),
            'new_month' => (int) $leadsMonth[$thisKey],
            'admitted_month' => (int) $admittedMonth[$thisKey],
        ];
        $closed = ($stageCounts['admitted'] ?? 0) + ($stageCounts['lost'] ?? 0);
        $crm['conversion'] = $closed ? round(100 * ($stageCounts['admitted'] ?? 0) / $closed) : null;

        // ---------------- staff
        $lastMonth = DB::table('erp_payslips')->max('month') ?: $monthStart->copy()->subMonth()->format('Y-m');
        $hr = [
            'employees' => DB::table('erp_employees')->whereNull('institute_id')->where('status', 'active')->count(),
            'monthly_salary' => (float) DB::table('erp_employees')->whereNull('institute_id')->where('status', 'active')->sum('monthly_salary'),
            'present_today' => DB::table('erp_attendance')->where('day', $today->toDateString())->whereIn('status', ['P', 'H'])->count(),
            'marked_today' => DB::table('erp_attendance')->where('day', $today->toDateString())->count(),
            'payroll_month' => $lastMonth,
            'payroll_paid' => (float) DB::table('erp_payslips')->where('month', $lastMonth)->where('status', 'paid')->sum('net_pay'),
            'payroll_due' => (float) DB::table('erp_payslips')->where('month', $lastMonth)->where('status', '!=', 'paid')->sum('net_pay'),
        ];

        // ---------------- learning, exams, classes
        $since30 = now('UTC')->subDays(30);
        $lms = [
            'courses' => DB::table('lms_courses')->where('status', 'published')->count(),
            'lessons' => DB::table('lms_lessons')->count(),
            'learners_30' => DB::table('lms_progress')->where('last_opened_at', '>=', $since30)->distinct()->count(DB::raw("CONCAT(student_source, '|', enrollment_no)")),
            'completed_30' => DB::table('lms_progress')->where('completed_at', '>=', $since30)->count(),
            'to_grade' => Schema::hasTable('lms_submissions') ? DB::table('lms_submissions')->whereNull('graded_at')->count() : 0,
        ];
        $exams = [
            'upcoming' => DB::table('exam_exams')->where('status', 'published')->where('end_at', '>=', now('UTC'))->count(),
            'attempts_30' => DB::table('exam_attempts')->where('started_at', '>=', $since30)->count(),
            'to_evaluate' => DB::table('exam_attempts')->where('desc_pending', '>', 0)->where('status', '!=', 'in_progress')->count(),
            'classes_week' => DB::table('online_classes')->where('status', 'scheduled')->whereBetween('starts_at', [now('UTC'), now('UTC')->addDays(7)])->count(),
            'classes_30' => DB::table('online_classes')->where('status', '!=', 'cancelled')->whereBetween('starts_at', [$since30, now('UTC')])->count(),
        ];

        return [
            'generated' => now(self::TZ)->format('d M Y, h:i A'),
            'fyLabel' => $fyStart->year . '-' . substr((string) ($fyStart->year + 1), 2),
            'labels' => $months->map(fn ($m) => $m->format('M y'))->all(),
            'series' => [
                'income' => array_values($income), 'expense' => array_values($out),
                'fees' => array_values($receipts), 'portal' => array_values($activations), 'other' => array_values($otherIn),
                'students' => array_values($newStudents), 'leads' => array_values($leadsMonth), 'admitted' => array_values($admittedMonth),
            ],
            'money' => [
                'month_in' => $income[$thisKey], 'month_out' => $out[$thisKey], 'fy_in' => $fyIncome, 'fy_out' => $fyOut,
                'outstanding' => $outstanding, 'overdue' => $overdue, 'overdue_students' => $overdueStudents, 'top_costs' => $topCosts,
            ],
            'students' => ['total' => $totalStudents, 'by_source' => $bySource, 'new_month' => (int) $newStudents[$thisKey]] + $portalStats,
            'crm' => $crm, 'hr' => $hr, 'lms' => $lms, 'exams' => $exams,
        ];
    }

    /** Sum (or count when $sumCol is null) per calendar month (IST) since $from. */
    private function monthly($query, string $dateCol, ?string $sumCol, Carbon $from, array $zero, bool $utcColumn = false): array
    {
        try {
            $expr = $utcColumn ? "DATE_FORMAT(CONVERT_TZ($dateCol, '+00:00', '+05:30'), '%Y-%m')" : "DATE_FORMAT($dateCol, '%Y-%m')";
            $rows = $query->where($dateCol, '>=', $utcColumn ? $from->copy()->subDay()->utc() : $from->toDateString())
                ->selectRaw("$expr ym, " . ($sumCol ? "SUM($sumCol)" : 'COUNT(*)') . ' v')->groupBy('ym')->pluck('v', 'ym');
        } catch (Throwable $e) {
            report($e);
            $rows = collect();
        }
        foreach ($rows as $ym => $v) {
            if (isset($zero[$ym])) {
                $zero[$ym] = (float) $v;
            }
        }

        return $zero;
    }
}
