<?php

namespace App\Http\Controllers;

use App\Services\FeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * ERP — HR and payroll (admin, HR or Accounts staff): employees, daily
 * attendance, monthly payslips. Paying a payslip records a "Salaries &
 * wages" expense in the cash book.
 *
 * Pay rule: payable days = days in the month the person was employed, minus
 * Absent and Unpaid-leave days, minus half of each Half day. Days not marked
 * count as present, so a missed register never cuts anyone's pay.
 */
class ErpHrController extends Controller
{
    private const TZ = 'Asia/Kolkata';
    public const STATUSES = ['P' => 'Present', 'A' => 'Absent', 'H' => 'Half day', 'L' => 'Paid leave', 'U' => 'Unpaid leave', 'O' => 'Holiday / off'];
    public const TYPES = ['full_time' => 'Full-time', 'part_time' => 'Part-time', 'contract' => 'Contract', 'visiting' => 'Visiting faculty'];

    public static function actor(): ?array
    {
        $staff = Auth::guard('staff')->user();
        if ($staff && $staff->is_active && in_array($staff->role, ['hr', 'accounts'], true)) {
            return ['type' => 'staff', 'id' => (int) $staff->id, 'name' => $staff->name];
        }
        $admin = Auth::guard('admin')->user();

        return $admin ? ['type' => 'admin', 'id' => (int) $admin->getAuthIdentifier(), 'name' => 'Admin'] : null;
    }

    // ------------------------------------------------------------ employees

    public function employees(Request $request)
    {
        $show = $request->query('show') === 'left' ? 'left' : 'active';
        $emps = DB::table('erp_employees')->whereNull('institute_id')->where('status', $show)->orderBy('name')->get();
        $linked = DB::table('erp_employees')->whereNotNull('staff_member_id')->pluck('staff_member_id');
        $staff = DB::table('staff_members')->where('is_active', true)->whereNotIn('id', $linked)->orderBy('name')->get(['id', 'name', 'role', 'email', 'mobile']);

        return view('erp.hr.employees', ['actor' => self::actor(), 'emps' => $emps, 'show' => $show, 'staff' => $staff, 'types' => self::TYPES, 'today' => Carbon::today(self::TZ)->toDateString(),
            'payroll' => (float) DB::table('erp_employees')->whereNull('institute_id')->where('status', 'active')->sum('monthly_salary')]);
    }

    public function storeEmployee(Request $request)
    {
        $data = $this->employeeData($request, null);
        $id = DB::transaction(function () use ($data) {
            $next = (int) DB::table('erp_employees')->lockForUpdate()->max('id') + 1;

            return DB::table('erp_employees')->insertGetId($data + ['emp_code' => ('' . org_short('GAHSC') . '-E') . str_pad((string) $next, 4, '0', STR_PAD_LEFT), 'status' => 'active', 'created_at' => now(), 'updated_at' => now()]);
        });
        $this->audit('hr.employee_added', 'employee:' . $id);

        return redirect()->route('erp-employee', $id)->with('success', 'Employee added.');
    }

    public function employee(int $id)
    {
        $e = $this->findEmployee($id);
        $month = Carbon::now(self::TZ)->format('Y-m');
        $att = DB::table('erp_attendance')->where('erp_employee_id', $id)->where('day', 'like', $month . '%')->pluck('status')->countBy();
        $slips = DB::table('erp_payslips')->where('erp_employee_id', $id)->orderByDesc('month')->limit(12)->get();
        $linked = DB::table('erp_employees')->whereNotNull('staff_member_id')->where('id', '!=', $id)->pluck('staff_member_id');
        $staff = DB::table('staff_members')->where('is_active', true)->whereNotIn('id', $linked)->orderBy('name')->get(['id', 'name', 'role']);
        $acct = $e->bank_account ? rescue(fn () => Crypt::decryptString($e->bank_account), null, false) : null;

        return view('erp.hr.employee', ['actor' => self::actor(), 'e' => $e, 'att' => $att, 'slips' => $slips, 'staff' => $staff, 'types' => self::TYPES, 'statuses' => self::STATUSES,
            'acctMasked' => $acct ? str_repeat('•', max(0, strlen($acct) - 4)) . substr($acct, -4) : null, 'month' => $month, 'today' => Carbon::today(self::TZ)->toDateString()]);
    }

    public function updateEmployee(Request $request, int $id)
    {
        $e = $this->findEmployee($id);
        $data = $this->employeeData($request, $e);
        $extra = $request->validate(['status' => 'required|in:active,left', 'left_on' => 'nullable|required_if:status,left|date']);
        DB::table('erp_employees')->where('id', $id)->update($data + ['status' => $extra['status'], 'left_on' => $extra['status'] === 'left' ? $extra['left_on'] : null, 'updated_at' => now()]);
        $this->audit('hr.employee_updated', 'employee:' . $id, ['status' => $extra['status']]);

        return back()->with('success', 'Saved.');
    }

    // ------------------------------------------------------------ attendance

    public function attendance(Request $request)
    {
        $day = rescue(fn () => Carbon::parse((string) $request->query('day', Carbon::today(self::TZ)->toDateString()))->toDateString(), Carbon::today(self::TZ)->toDateString(), false);
        $emps = $this->employedOn($day);
        $marks = DB::table('erp_attendance')->where('day', $day)->whereIn('erp_employee_id', $emps->pluck('id'))->get()->keyBy('erp_employee_id');
        // Month summary
        $month = substr($day, 0, 7);
        $sum = DB::table('erp_attendance')->where('day', 'like', $month . '%')->select('erp_employee_id', 'status', DB::raw('COUNT(*) n'))->groupBy('erp_employee_id', 'status')->get()->groupBy('erp_employee_id');

        return view('erp.hr.attendance', ['actor' => self::actor(), 'day' => $day, 'emps' => $emps, 'marks' => $marks, 'sum' => $sum, 'statuses' => self::STATUSES, 'month' => $month,
            'allEmps' => DB::table('erp_employees')->whereNull('institute_id')->where(fn ($w) => $w->where('status', 'active')->orWhere('left_on', '>=', $month . '-01'))->orderBy('name')->get()]);
    }

    public function saveAttendance(Request $request)
    {
        $actor = self::actor();
        $data = $request->validate(['day' => 'required|date|before_or_equal:today', 'mark' => 'array', 'mark.*' => ['nullable', Rule::in(array_keys(self::STATUSES))], 'note' => 'array', 'note.*' => 'nullable|string|max:190']);
        $day = Carbon::parse($data['day'])->toDateString();
        $ids = $this->employedOn($day)->pluck('id')->flip();
        $n = 0;
        foreach (($data['mark'] ?? []) as $empId => $status) {
            if (!isset($ids[(int) $empId])) {
                continue;
            }
            if (!$status) {
                $n += DB::table('erp_attendance')->where('erp_employee_id', $empId)->where('day', $day)->delete();
                continue;
            }
            DB::table('erp_attendance')->updateOrInsert(['erp_employee_id' => (int) $empId, 'day' => $day],
                ['status' => $status, 'note' => $data['note'][$empId] ?? null, 'marked_by_type' => $actor['type'], 'marked_by' => $actor['id'], 'updated_at' => now(), 'created_at' => now()]);
            $n++;
        }

        return redirect()->route('erp-attendance', ['day' => $day])->with('success', "Attendance saved for $n employee(s).");
    }

    // ------------------------------------------------------------ payroll

    public function payroll(Request $request)
    {
        $month = $this->month($request->query('month'));
        $slips = DB::table('erp_payslips as p')->join('erp_employees as e', 'e.id', '=', 'p.erp_employee_id')->where('p.month', $month)
            ->orderBy('e.name')->get(['p.*', 'e.name', 'e.emp_code', 'e.designation']);

        return view('erp.hr.payroll', ['actor' => self::actor(), 'month' => $month, 'slips' => $slips, 'modes' => ErpFinanceController::MODES,
            'label' => Carbon::parse($month . '-01')->format('F Y'), 'today' => Carbon::today(self::TZ)->toDateString(),
            'missing' => $this->employedInMonth($month)->whereNotIn('id', $slips->pluck('erp_employee_id'))->count()]);
    }

    /** Create or refresh draft payslips (final and paid ones are never changed). */
    public function generate(Request $request)
    {
        $month = $this->month($request->input('month'));
        abort_if($month > Carbon::now(self::TZ)->format('Y-m'), 422, 'Payroll can be made for this month or earlier.');
        $n = 0;
        foreach ($this->employedInMonth($month) as $e) {
            $slip = DB::table('erp_payslips')->where('erp_employee_id', $e->id)->where('month', $month)->first();
            if ($slip && $slip->status !== 'draft') {
                continue;
            }
            [$days, $payable, $marked] = $this->payableDays($e, $month);
            $earned = round((float) $e->monthly_salary * $payable / $days, 2);
            $bonus = (float) ($slip->bonus ?? 0);
            $ded = (float) ($slip->deductions ?? 0);
            $row = ['days_in_month' => $days, 'payable_days' => $payable, 'attendance_marked' => $marked, 'base_salary' => $e->monthly_salary, 'earned' => $earned,
                'net_pay' => max(0, round($earned + $bonus - $ded, 2)), 'updated_at' => now()];
            if ($slip) {
                DB::table('erp_payslips')->where('id', $slip->id)->update($row);
            } else {
                DB::table('erp_payslips')->insert($row + ['erp_employee_id' => $e->id, 'month' => $month, 'bonus' => 0, 'deductions' => 0, 'status' => 'draft', 'created_at' => now()]);
            }
            $n++;
        }
        $this->audit('hr.payroll_generated', 'month:' . $month, ['slips' => $n]);

        return redirect()->route('erp-payroll', ['month' => $month])->with('success', "$n draft payslip(s) made from attendance.");
    }

    public function updateSlip(Request $request, int $id)
    {
        $slip = $this->findSlip($id);
        abort_unless($slip->status === 'draft', 409, 'Only a draft payslip can be changed.');
        $data = $request->validate(['bonus' => 'required|numeric|min:0|max:9999999', 'deductions' => 'required|numeric|min:0|max:9999999', 'deduction_note' => 'nullable|string|max:250']);
        DB::table('erp_payslips')->where('id', $id)->update($data + ['net_pay' => max(0, round((float) $slip->earned + (float) $data['bonus'] - (float) $data['deductions'], 2)), 'updated_at' => now()]);

        return back()->with('success', 'Payslip updated.');
    }

    public function finalize(Request $request)
    {
        $month = $this->month($request->input('month'));
        $n = DB::table('erp_payslips')->where('month', $month)->where('status', 'draft')->update(['status' => 'final', 'updated_at' => now()]);
        $this->audit('hr.payroll_finalised', 'month:' . $month, ['slips' => $n]);

        return back()->with('success', "$n payslip(s) finalised. They can now be paid.");
    }

    /** Pay one final payslip: records the salary expense in the cash book. */
    public function pay(Request $request, int $id)
    {
        $actor = self::actor();
        $slip = $this->findSlip($id);
        abort_unless($slip->status === 'final', 409, 'Finalise the payslip first.');
        $data = $request->validate(['paid_on' => 'required|date|before_or_equal:today', 'pay_mode' => ['required', Rule::in(array_keys(ErpFinanceController::MODES))], 'pay_reference' => 'nullable|string|max:120']);
        $e = $this->findEmployee((int) $slip->erp_employee_id);
        $cat = DB::table('erp_finance_categories')->whereNull('institute_id')->where('direction', 'out')->where('name', 'Salaries & wages')->value('id')
            ?? DB::table('erp_finance_categories')->insertGetId(['direction' => 'out', 'name' => 'Salaries & wages', 'position' => 2, 'created_at' => now(), 'updated_at' => now()]);
        DB::transaction(function () use ($slip, $data, $e, $cat, $actor) {
            $entry = DB::table('erp_finance_entries')->insertGetId([
                'direction' => 'out', 'erp_finance_category_id' => $cat, 'entry_date' => $data['paid_on'], 'amount' => $slip->net_pay, 'party' => $e->name . ' (' . $e->emp_code . ')',
                'mode' => $data['pay_mode'], 'reference' => $data['pay_reference'] ?? null, 'note' => 'Salary ' . Carbon::parse($slip->month . '-01')->format('F Y'),
                'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('erp_payslips')->where('id', $slip->id)->update($data + ['status' => 'paid', 'erp_finance_entry_id' => $entry, 'updated_at' => now()]);
        });
        $this->audit('hr.salary_paid', 'payslip:' . $id, ['amount' => $slip->net_pay]);

        return back()->with('success', 'Salary paid and added to the cash book.');
    }

    public function payslip(int $id)
    {
        return self::renderSlip($id, null);
    }

    /** Printable payslip; $staffId limits it to that staff member's own. */
    public static function renderSlip(int $id, ?int $staffId)
    {
        $s = DB::table('erp_payslips as p')->join('erp_employees as e', 'e.id', '=', 'p.erp_employee_id')->where('p.id', $id)->first(['p.*', 'e.name', 'e.emp_code', 'e.designation', 'e.department', 'e.joined_on', 'e.bank_ifsc', 'e.bank_account', 'e.staff_member_id']);
        abort_unless($s, 404);
        if ($staffId !== null) {
            abort_unless((int) $s->staff_member_id === $staffId && $s->status !== 'draft', 404);
        }
        $att = DB::table('erp_attendance')->where('erp_employee_id', $s->erp_employee_id)->where('day', 'like', $s->month . '%')->pluck('status')->countBy();
        $acct = $s->bank_account ? rescue(fn () => Crypt::decryptString($s->bank_account), null, false) : null;

        return view('erp.hr.payslip', ['s' => $s, 'att' => $att, 'statuses' => self::STATUSES, 'words' => FeeService::words((float) $s->net_pay),
            'acct' => $acct ? str_repeat('X', max(0, strlen($acct) - 4)) . substr($acct, -4) : null, 'modes' => ErpFinanceController::MODES]);
    }

    // ------------------------------------------------------------ helpers

    private function employeeData(Request $request, ?object $e): array
    {
        $d = $request->validate([
            'name' => 'required|string|min:2|max:250', 'designation' => 'nullable|string|max:120', 'department' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:20', 'email' => 'nullable|email|max:250', 'joined_on' => 'required|date',
            'employment_type' => ['required', Rule::in(array_keys(self::TYPES))], 'monthly_salary' => 'required|numeric|min:0|max:9999999',
            'bank_account' => ['nullable', 'regex:/^[0-9]{6,20}$/'], 'bank_ifsc' => ['nullable', 'regex:/^[A-Za-z]{4}0[A-Za-z0-9]{6}$/'],
            'staff_member_id' => ['nullable', 'integer', Rule::exists('staff_members', 'id'), Rule::unique('erp_employees', 'staff_member_id')->ignore($e->id ?? null)],
        ], ['bank_account.regex' => 'Bank account number: 6 to 20 digits.', 'bank_ifsc.regex' => 'IFSC looks like SBIN0001234.']);
        $row = collect($d)->except(['bank_account'])->all();
        $row['bank_ifsc'] = isset($d['bank_ifsc']) ? strtoupper($d['bank_ifsc']) : null;
        if (!empty($d['bank_account'])) {
            $row['bank_account'] = Crypt::encryptString($d['bank_account']);   // blank keeps the saved number
        } elseif (!$e) {
            $row['bank_account'] = null;
        }

        return $row;
    }

    private function employedOn(string $day)
    {
        return DB::table('erp_employees')->whereNull('institute_id')->where('joined_on', '<=', $day)
            ->where(fn ($w) => $w->where('status', 'active')->orWhere('left_on', '>=', $day))->orderBy('name')->get();
    }

    private function employedInMonth(string $month)
    {
        $first = $month . '-01';
        $last = Carbon::parse($first)->endOfMonth()->toDateString();

        return DB::table('erp_employees')->whereNull('institute_id')->where('joined_on', '<=', $last)
            ->where(fn ($w) => $w->where('status', 'active')->orWhere('left_on', '>=', $first))->orderBy('name')->get();
    }

    /** [days in month, payable days, any attendance marked] */
    private function payableDays(object $e, string $month): array
    {
        $first = Carbon::parse($month . '-01');
        $days = $first->daysInMonth;
        $start = max($first->toDateString(), Carbon::parse($e->joined_on)->toDateString());
        $end = min($first->copy()->endOfMonth()->toDateString(), $e->left_on ? Carbon::parse($e->left_on)->toDateString() : '9999-12-31');
        $employed = $start > $end ? 0 : Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1;
        $marks = DB::table('erp_attendance')->where('erp_employee_id', $e->id)->whereBetween('day', [$start, $end])->pluck('status')->countBy();
        $lost = (float) ($marks['A'] ?? 0) + (float) ($marks['U'] ?? 0) + 0.5 * (float) ($marks['H'] ?? 0);

        return [$days, max(0, round($employed - $lost, 1)), $marks->isNotEmpty()];
    }

    private function month(?string $m): string
    {
        return $m && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m) ? $m : Carbon::now(self::TZ)->format('Y-m');
    }

    private function findEmployee(int $id): object
    {
        $e = DB::table('erp_employees')->where('id', $id)->whereNull('institute_id')->first();
        abort_unless($e, 404);

        return $e;
    }

    private function findSlip(int $id): object
    {
        $s = DB::table('erp_payslips')->where('id', $id)->first();
        abort_unless($s, 404);

        return $s;
    }

    private function audit(string $action, string $subject, array $meta = []): void
    {
        $actor = self::actor();
        DB::table('exam_audit_logs')->insert(['actor_type' => $actor['type'] ?? 'system', 'actor_id' => $actor['id'] ?? null, 'action' => $action, 'subject' => $subject,
            'meta' => $meta ? json_encode($meta) : null, 'ip' => request()->ip(), 'created_at' => now('UTC')]);
    }
}
