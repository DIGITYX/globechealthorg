<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/** Staff portal: the signed-in staff member's own payslips (final or paid only). */
class StaffPayslipController extends Controller
{
    public function index()
    {
        $staffId = (int) Auth::guard('staff')->id();
        $employee = DB::table('erp_employees')->where('staff_member_id', $staffId)->first();
        $slips = $employee
            ? DB::table('erp_payslips')->where('erp_employee_id', $employee->id)->whereIn('status', ['final', 'paid'])->orderByDesc('month')->get()
            : collect();

        return view('erp.hr.my-payslips', compact('employee', 'slips'));
    }

    public function show(int $id)
    {
        return ErpHrController::renderSlip($id, (int) Auth::guard('staff')->id());
    }
}
