<?php

namespace App\Http\Controllers;

use App\Services\FeeService;
use Illuminate\Support\Facades\DB;

/** Students: their own fee account (dues, payments) and receipts. Read-only. */
class StudentFeeController extends Controller
{
    public function index(FeeService $fees)
    {
        $me = $this->me();
        if (!$me) {
            session(['student_return' => route('my-fees')]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to see your fees.');
        }
        \App\Support\FeeAutoOpen::forStudent($me['source'], $me['enrollment_no']);   // a new admission may not have been picked up yet
        $account = DB::table('erp_fee_accounts')->where('student_source', $me['source'])->where('enrollment_no', $me['enrollment_no'])->first();

        return view('erp.fees.student', ['me' => $me, 'a' => $account, 's' => $account ? $fees->summary($account) : null, 'modes' => FeeService::MODES]);
    }

    public function receipt(int $receiptId)
    {
        $me = $this->me();
        abort_unless($me, 403);

        return ErpFeeController::renderReceipt($receiptId, $me);
    }

    private function me(): ?array
    {
        return session('student_login') && session('student_enrollment') && session('student_type')
            ? ['source' => (string) session('student_type'), 'enrollment_no' => (string) session('student_enrollment'), 'name' => (string) session('student_name')]
            : null;
    }
}
