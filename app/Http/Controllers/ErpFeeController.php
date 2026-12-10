<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Services\FeeService;
use App\Support\ExamActor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * ERP — student fees (admin or the Accounts staff role): fee plans, student
 * fee accounts, receipts (offline payments), the dues report. Head-office
 * scope (institute_id null) for now; centres get their own scope with plans.
 */
class ErpFeeController extends Controller
{
    private const TZ = 'Asia/Kolkata';

    public function __construct(private FeeService $fees, private ExamModeService $students)
    {
    }

    public static function actor(): ?array
    {
        $staff = Auth::guard('staff')->user();
        if ($staff && $staff->is_active && $staff->role === 'accounts') {
            return ['type' => 'staff', 'id' => (int) $staff->id, 'name' => $staff->name];
        }
        $admin = Auth::guard('admin')->user();

        return $admin ? ['type' => 'admin', 'id' => (int) $admin->getAuthIdentifier(), 'name' => 'Admin'] : null;
    }

    public function dashboard()
    {
        $today = Carbon::today(self::TZ);
        $fyStart = Carbon::create($today->month >= 4 ? $today->year : $today->year - 1, 4, 1, 0, 0, 0, self::TZ);
        $valid = DB::table('erp_receipts')->whereNull('cancelled_at');
        $stats = [
            'today' => (float) (clone $valid)->where('paid_on', $today->toDateString())->sum('amount'),
            'month' => (float) (clone $valid)->where('paid_on', '>=', $today->copy()->startOfMonth()->toDateString())->sum('amount'),
            'fy' => (float) (clone $valid)->where('paid_on', '>=', $fyStart->toDateString())->sum('amount'),
            'accounts' => DB::table('erp_fee_accounts')->whereNull('institute_id')->count(),
        ];
        $outstanding = $overdue = 0.0;
        $dueCount = 0;
        foreach (DB::table('erp_fee_accounts')->whereNull('institute_id')->get() as $a) {
            $s = $this->fees->summary($a);
            $outstanding += max(0, $s['balance']);
            $overdue += $s['overdue'];
            $dueCount += $s['overdue'] > 0 ? 1 : 0;
        }
        $recent = DB::table('erp_receipts as r')->join('erp_fee_accounts as a', 'a.id', '=', 'r.erp_fee_account_id')
            ->orderByDesc('r.id')->limit(12)->get(['r.*', 'a.student_name', 'a.enrollment_no']);

        $auto = \App\Support\FeeAutoOpen::settings();
        $auto['opened'] = DB::table('erp_fee_accounts')->where('created_by_type', 'system')->count();

        return view('erp.fees.dashboard', ['actor' => self::actor(), 'stats' => $stats + compact('outstanding', 'overdue', 'dueCount'), 'recent' => $recent, 'modes' => FeeService::MODES, 'fyLabel' => $fyStart->year . '-' . substr((string) ($fyStart->year + 1), 2), 'auto' => $auto,
            'remind' => ['on' => \App\Support\FeeReminders::enabled()] + \App\Support\FeeReminders::stats()]);
    }

    /** Email fee reminders on/off. */
    public function saveRemind(Request $request)
    {
        $actor = self::actor();
        $on = (bool) ($request->validate(['on' => 'nullable|boolean'])['on'] ?? false);
        \App\Support\FeeReminders::setEnabled($on, $actor['id']);
        $this->audit('erp.fee_reminders', 'fees:remind', ['on' => $on]);
        $n = $on ? \App\Support\FeeReminders::run() : 0;

        return back()->with('success', $on ? 'Email fee reminders are on.' . ($n ? " Sent now: $n." : '') : 'Email fee reminders are off.');
    }

    /** Fee accounts for new admissions: on/off, from when, centre students too. */
    public function saveAuto(Request $request)
    {
        $actor = self::actor();
        $data = $request->validate(['on' => 'nullable|boolean', 'from' => 'nullable|required_if:on,1|date', 'centre' => 'nullable|boolean'],
            ['from.required_if' => 'Choose the date from which new admissions get a fee account.']);
        $on = (bool) ($data['on'] ?? false);
        // The date is an Indian date: accounts start for students added from 00:00 IST that day.
        $from = $on ? Carbon::parse($data['from'], self::TZ)->startOfDay()->utc() : null;
        \App\Support\FeeAutoOpen::save($on, $from, (bool) ($data['centre'] ?? false), $actor['id']);
        $this->audit('erp.auto_open_settings', 'fees:auto', ['on' => $on, 'from' => $from?->toDateTimeString(), 'centre' => (bool) ($data['centre'] ?? false)]);
        $r = $on ? \App\Support\FeeAutoOpen::run() : ['opened' => 0, 'no_plan' => []];

        return back()->with('success', $on ? 'Saved. New admissions now get a fee account automatically.' . ($r['opened'] ? " Opened just now: {$r['opened']}." : '') : 'Saved. New admissions no longer get a fee account automatically.');
    }

    // ------------------------------------------------------------ plans

    public function plans()
    {
        $plans = DB::table('erp_fee_plans as p')->whereNull('p.institute_id')->select('p.*')
            ->selectSub(DB::table('erp_fee_plan_items')->whereColumn('erp_fee_plan_id', 'p.id')->selectRaw('COALESCE(SUM(amount),0)'), 'total')
            ->selectSub(DB::table('erp_fee_accounts')->whereColumn('erp_fee_plan_id', 'p.id')->selectRaw('COUNT(*)'), 'students')
            ->orderBy('p.course_name')->get();
        $courses = DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name');
        $missing = $courses->diff($plans->pluck('course_name'))->count();

        return view('erp.fees.plans', ['actor' => self::actor(), 'plans' => $plans, 'courses' => $courses, 'missing' => $missing]);
    }

    /** A standard fee plan (from the course master) for every course that has no head-office plan yet. No student is charged. */
    public function storeAllPlans()
    {
        $actor = self::actor();
        $have = DB::table('erp_fee_plans')->whereNull('institute_id')->distinct()->pluck('course_name')->flip();
        $made = 0;
        foreach (DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name') as $course) {
            $items = isset($have[$course]) ? [] : $this->fees->itemsFromCourse($course);
            if (!$items) {
                continue;
            }
            DB::transaction(function () use ($course, $items, $actor) {
                $id = DB::table('erp_fee_plans')->insertGetId(['course_name' => $course, 'name' => $course . ' — standard fees', 'is_active' => true,
                    'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now()]);
                foreach ($items as $i => $it) {
                    DB::table('erp_fee_plan_items')->insert($it + ['erp_fee_plan_id' => $id, 'position' => $i + 1]);
                }
            });
            $made++;
        }
        $this->audit('erp.plans_built_from_courses', 'plans:all', ['created' => $made]);

        return back()->with('success', "Fee plans created from the course master: {$made}. No student has been charged; open accounts when you are ready.");
    }

    public function storePlan(Request $request)
    {
        $actor = self::actor();
        $data = $request->validate(['course_name' => ['required', 'string', Rule::exists('create_courses', 'academic_course_name')], 'name' => 'nullable|string|max:255']);
        $id = DB::transaction(function () use ($data, $actor) {
            $id = DB::table('erp_fee_plans')->insertGetId(['course_name' => $data['course_name'], 'name' => $data['name'] ?: $data['course_name'] . ' — standard fees', 'is_active' => true,
                'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now()]);
            foreach ($this->fees->itemsFromCourse($data['course_name']) as $i => $it) {
                DB::table('erp_fee_plan_items')->insert($it + ['erp_fee_plan_id' => $id, 'position' => $i + 1]);
            }

            return $id;
        });
        $this->audit('erp.plan_created', 'plan:' . $id);

        return redirect()->route('erp-plan', $id)->with('success', 'Fee plan created from the course master. Check the instalments and due months.');
    }

    public function plan(int $id)
    {
        $plan = $this->findPlan($id);
        $items = DB::table('erp_fee_plan_items')->where('erp_fee_plan_id', $id)->orderBy('due_after_months')->orderBy('position')->get();

        return view('erp.fees.plan', ['actor' => self::actor(), 'plan' => $plan, 'items' => $items]);
    }

    public function updatePlan(Request $request, int $id)
    {
        $this->findPlan($id);
        $data = $request->validate(['name' => 'required|string|max:255', 'is_active' => 'nullable|boolean']);
        DB::table('erp_fee_plans')->where('id', $id)->update(['name' => $data['name'], 'is_active' => (bool) ($data['is_active'] ?? false), 'updated_at' => now()]);

        return back()->with('success', 'Plan saved.');
    }

    public function addItem(Request $request, int $id)
    {
        $this->findPlan($id);
        $data = $request->validate(['label' => 'required|string|max:255', 'amount' => 'required|numeric|min:0|max:9999999', 'due_after_months' => 'required|integer|min:0|max:120']);
        DB::table('erp_fee_plan_items')->insert($data + ['erp_fee_plan_id' => $id, 'position' => (int) DB::table('erp_fee_plan_items')->where('erp_fee_plan_id', $id)->max('position') + 1]);

        return back()->with('success', 'Instalment added. Students already on this plan keep their dues; new students get it.');
    }

    public function deleteItem(int $id, int $itemId)
    {
        $this->findPlan($id);
        DB::table('erp_fee_plan_items')->where('erp_fee_plan_id', $id)->where('id', $itemId)->delete();

        return back()->with('success', 'Instalment removed from the plan.');
    }

    // ------------------------------------------------------------ students

    public function students(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $found = $q !== '' ? $this->fees->searchStudents($q) : collect();
        $have = DB::table('erp_fee_accounts')->whereIn('enrollment_no', $found->pluck('enrollment_no'))->get()->keyBy(fn ($a) => $a->student_source . '|' . $a->enrollment_no);
        $recent = DB::table('erp_fee_accounts')->whereNull('institute_id')->orderByDesc('updated_at')->limit(25)->get();
        $plans = DB::table('erp_fee_plans')->whereNull('institute_id')->where('is_active', true)->orderBy('course_name')->get();

        return view('erp.fees.students', ['actor' => self::actor(), 'q' => $q, 'found' => $found, 'have' => $have, 'recent' => $recent, 'plans' => $plans, 'today' => Carbon::today(self::TZ)->toDateString()]);
    }

    public function openAccount(Request $request)
    {
        $data = $request->validate([
            'student' => 'required|string|max:140',                 // "source|enrollment"
            'plan_id' => ['nullable', 'integer', Rule::exists('erp_fee_plans', 'id')],
            'start_date' => 'required|date',
            'discount' => 'nullable|numeric|min:0|max:9999999',
            'discount_note' => 'nullable|string|max:255',
        ]);
        [$src, $enr] = array_pad(explode('|', $data['student'], 2), 2, '');
        abort_unless(isset(ExamModeService::SOURCES[$src]) && $this->students->exists($src, $enr), 422, 'Student not found.');
        $existing = DB::table('erp_fee_accounts')->where('student_source', $src)->where('enrollment_no', $enr)->value('id');
        if ($existing) {
            return redirect()->route('erp-account', $existing);
        }
        $id = $this->createAccount($src, $enr, $data['plan_id'] ?? null, Carbon::parse($data['start_date']), (float) ($data['discount'] ?? 0), $data['discount_note'] ?? null);

        return redirect()->route('erp-account', $id)->with('success', 'Fee account opened.');
    }

    /** Give a plan to every student of its course (optionally one session) who has no fee account yet. */
    public function bulkAssign(Request $request)
    {
        $data = $request->validate(['plan_id' => ['required', 'integer', Rule::exists('erp_fee_plans', 'id')], 'session' => 'nullable|string|max:60', 'start_date' => 'required|date']);
        $plan = $this->findPlan((int) $data['plan_id']);
        $made = 0;
        foreach ($this->students->studentsForCourse($plan->course_name, $data['session'] ?: null) as $s) {
            if (DB::table('erp_fee_accounts')->where('student_source', $s['source'])->where('enrollment_no', $s['enrollment_no'])->exists()) {
                continue;
            }
            $this->createAccount($s['source'], $s['enrollment_no'], $plan->id, Carbon::parse($data['start_date']), 0, null);
            $made++;
        }
        $this->audit('erp.bulk_assign', 'plan:' . $plan->id, ['accounts' => $made, 'session' => $data['session'] ?? null]);

        return back()->with('success', "$made fee account(s) opened for {$plan->course_name}" . ($data['session'] ? " ({$data['session']})" : '') . '.');
    }

    public function account(int $id)
    {
        $account = $this->findAccount($id);

        return view('erp.fees.account', ['actor' => self::actor(), 'a' => $account, 's' => $this->fees->summary($account), 'modes' => FeeService::MODES, 'today' => Carbon::today(self::TZ)->toDateString(), 'tz' => self::TZ]);
    }

    public function updateAccount(Request $request, int $id)
    {
        $this->findAccount($id);
        $data = $request->validate(['discount' => 'required|numeric|min:0|max:9999999', 'discount_note' => 'nullable|string|max:255']);
        DB::table('erp_fee_accounts')->where('id', $id)->update($data + ['updated_at' => now()]);
        $this->audit('erp.discount', 'account:' . $id, $data);

        return back()->with('success', 'Discount saved.');
    }

    public function addDue(Request $request, int $id)
    {
        $this->findAccount($id);
        $data = $request->validate(['label' => 'required|string|max:255', 'amount' => 'required|numeric|min:1|max:9999999', 'due_date' => 'required|date']);
        DB::table('erp_fee_dues')->insert($data + ['erp_fee_account_id' => $id, 'position' => 99, 'created_at' => now(), 'updated_at' => now()]);
        $this->audit('erp.due_added', 'account:' . $id, $data);

        return back()->with('success', 'Charge added.');
    }

    public function deleteDue(int $id, int $dueId)
    {
        $this->findAccount($id);
        DB::table('erp_fee_dues')->where('erp_fee_account_id', $id)->where('id', $dueId)->delete();
        $this->audit('erp.due_removed', 'account:' . $id, ['due' => $dueId]);

        return back()->with('success', 'Charge removed.');
    }

    public function storeReceipt(Request $request, int $id)
    {
        $actor = self::actor();
        $account = $this->findAccount($id);
        $balance = $this->fees->summary($account)['balance'];
        $data = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . max(1, $balance),
            'paid_on' => 'required|date|before_or_equal:today',
            'mode' => ['required', Rule::in(array_keys(FeeService::MODES))],
            'reference' => 'nullable|required_unless:mode,cash|string|max:120',
            'note' => 'nullable|string|max:500',
        ], ['amount.max' => 'The amount is more than the balance due (' . FeeService::inr($balance) . ').', 'reference.required_unless' => 'Write the UPI / bank / cheque reference.']);
        $rid = DB::transaction(function () use ($data, $id, $actor) {
            $no = $this->fees->nextReceiptNo(Carbon::parse($data['paid_on']));

            return DB::table('erp_receipts')->insertGetId($data + ['receipt_no' => $no, 'erp_fee_account_id' => $id, 'received_by_type' => $actor['type'], 'received_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now()]);
        });
        DB::table('erp_fee_accounts')->where('id', $id)->update(['updated_at' => now()]);
        $this->audit('erp.receipt', 'receipt:' . $rid, ['amount' => $data['amount'], 'mode' => $data['mode']]);

        return redirect()->route('erp-account', $id)->with('success', 'Payment recorded.')->with('print_receipt', $rid);
    }

    public function cancelReceipt(Request $request, int $id, int $receiptId)
    {
        $actor = self::actor();
        $this->findAccount($id);
        $data = $request->validate(['reason' => 'required|string|min:5|max:255']);
        $n = DB::table('erp_receipts')->where('erp_fee_account_id', $id)->where('id', $receiptId)->whereNull('cancelled_at')
            ->update(['cancelled_at' => now('UTC'), 'cancel_reason' => $data['reason'], 'cancelled_by_type' => $actor['type'], 'cancelled_by' => $actor['id'], 'updated_at' => now()]);
        abort_unless($n, 404);
        $this->audit('erp.receipt_cancelled', 'receipt:' . $receiptId, $data);

        return back()->with('success', 'Receipt cancelled. It stays in the records, marked cancelled.');
    }

    public function receipt(int $receiptId)
    {
        return self::renderReceipt($receiptId, null);
    }

    /** Printable receipt; $owner limits it to one student's own receipts. */
    public static function renderReceipt(int $receiptId, ?array $owner)
    {
        $r = DB::table('erp_receipts as r')->join('erp_fee_accounts as a', 'a.id', '=', 'r.erp_fee_account_id')->where('r.id', $receiptId)
            ->select('r.*', 'a.student_name', 'a.enrollment_no', 'a.student_source', 'a.course_name', 'a.session', 'a.centre_name', 'a.id as account_id')->first();
        abort_unless($r, 404);
        if ($owner) {
            abort_unless($r->student_source === $owner['source'] && $r->enrollment_no === $owner['enrollment_no'], 404);
        }
        $account = DB::table('erp_fee_accounts')->where('id', $r->account_id)->first();

        return view('erp.fees.receipt', ['r' => $r, 'words' => FeeService::words((float) $r->amount), 'modes' => FeeService::MODES,
            'balance' => app(FeeService::class)->summary($account)['balance'], 'by' => ExamActor::label($r->received_by_type, $r->received_by)]);
    }

    // ------------------------------------------------------------ report

    public function dues(Request $request)
    {
        $f = $request->validate(['course' => 'nullable|string|max:255', 'session' => 'nullable|string|max:60', 'centre' => 'nullable|string|max:255', 'only' => 'nullable|in:overdue,balance,all']);
        $only = $f['only'] ?? 'balance';
        $rows = DB::table('erp_fee_accounts')->whereNull('institute_id')
            ->when($f['course'] ?? null, fn ($q, $v) => $q->where('course_name', $v))
            ->when($f['session'] ?? null, fn ($q, $v) => $q->where('session', $v))
            ->when($f['centre'] ?? null, fn ($q, $v) => $q->where('centre_name', $v))
            ->orderBy('course_name')->orderBy('student_name')->get()
            ->map(fn ($a) => (object) ((array) $a + array_intersect_key($this->fees->summary($a), array_flip(['charges', 'paid', 'balance', 'overdue', 'discount']))))
            ->filter(fn ($a) => $only === 'all' || ($only === 'overdue' ? $a->overdue > 0 : $a->balance > 0))->values();

        if ($request->query('csv')) {
            $out = fopen('php://temp', 'w+');
            fputcsv($out, ['Enrollment', 'Student', 'Course', 'Session', 'Centre', 'Charges', 'Discount', 'Paid', 'Balance', 'Overdue']);
            foreach ($rows as $a) {
                fputcsv($out, [$a->enrollment_no, $a->student_name, $a->course_name, $a->session, $a->centre_name, $a->charges, $a->discount, $a->paid, $a->balance, $a->overdue]);
            }
            rewind($out);

            return response(stream_get_contents($out), 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="fee-dues-' . date('Y-m-d') . '.csv"']);
        }
        $opts = DB::table('erp_fee_accounts')->whereNull('institute_id');

        return view('erp.fees.dues', ['actor' => self::actor(), 'rows' => $rows, 'f' => $f + ['only' => $only],
            'courses' => (clone $opts)->distinct()->orderBy('course_name')->pluck('course_name')->filter(),
            'sessions' => (clone $opts)->distinct()->orderBy('session')->pluck('session')->filter(),
            'centres' => (clone $opts)->distinct()->orderBy('centre_name')->pluck('centre_name')->filter()]);
    }

    // ------------------------------------------------------------ helpers

    private function createAccount(string $src, string $enr, ?int $planId, Carbon $start, float $discount, ?string $note): int
    {
        $actor = self::actor();
        $id = $this->fees->openAccount($src, $enr, $planId, $start, $discount, $note, $actor['type'], (int) $actor['id']);
        $this->audit('erp.account_opened', 'account:' . $id, ['plan' => $planId]);

        return $id;
    }

    private function findPlan(int $id): object
    {
        $p = DB::table('erp_fee_plans')->where('id', $id)->whereNull('institute_id')->first();
        abort_unless($p, 404);

        return $p;
    }

    private function findAccount(int $id): object
    {
        $a = DB::table('erp_fee_accounts')->where('id', $id)->whereNull('institute_id')->first();
        abort_unless($a, 404);

        return $a;
    }

    private function audit(string $action, string $subject, array $meta = []): void
    {
        $actor = self::actor();
        DB::table('exam_audit_logs')->insert(['actor_type' => $actor['type'] ?? 'system', 'actor_id' => $actor['id'] ?? null, 'action' => $action, 'subject' => $subject,
            'meta' => $meta ? json_encode($meta) : null, 'ip' => request()->ip(), 'created_at' => now('UTC')]);
    }
}
