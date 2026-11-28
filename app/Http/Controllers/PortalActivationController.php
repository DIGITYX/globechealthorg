<?php

namespace App\Http\Controllers;

use App\Support\PortalAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Students: portal status, and a payment proof for the yearly activation (approved by the office). */
class PortalActivationController extends Controller
{
    public function show()
    {
        $me = $this->me();
        if (!$me) {
            return redirect()->route('Studentlogin');
        }
        $status = PortalAccess::status($me['source'], $me['enrollment_no']);
        $history = DB::table('portal_activations')->where('student_source', $me['source'])->where('enrollment_no', $me['enrollment_no'])->orderByDesc('id')->limit(10)->get();

        return view('portal-activation', ['me' => $me, 's' => $status, 'history' => $history, 'fee' => (float) config('portal.activation_fee'),
            'bank' => \App\Models\BankDetail::first(), 'today' => Carbon::today('Asia/Kolkata')->toDateString()]);
    }

    public function store(Request $request)
    {
        $me = $this->me();
        abort_unless($me, 403);
        if (PortalAccess::status($me['source'], $me['enrollment_no'])['pending']) {
            return back()->with('failed', 'Your earlier request is still being checked.');
        }
        $data = $request->validate([
            'payment_mode' => 'required|in:upi,bank',
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_reference' => 'required|string|min:4|max:120',
            'screenshot' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], ['payment_reference.required' => 'Enter the UPI / UTR / transaction number.', 'screenshot.required' => 'Upload the payment screenshot or receipt.']);
        DB::table('portal_activations')->insert([
            'student_source' => $me['source'], 'enrollment_no' => $me['enrollment_no'], 'student_name' => $me['name'] ?: null,
            'amount' => (float) config('portal.activation_fee'), 'payment_mode' => $data['payment_mode'], 'payment_reference' => $data['payment_reference'],
            'payment_date' => $data['payment_date'], 'screenshot' => $request->file('screenshot')->store('portal-activations', 'local'),
            'status' => 'pending', 'requested_at' => now('UTC'), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $who = ($me['name'] ?: '') . ' (' . $me['enrollment_no'] . ')';
        \App\Support\Notify::admin('Portal activation request', trim($who) . ' sent payment proof ' . $data['payment_reference'], route('erp-activations'), 'unlock');
        \App\Support\Notify::roles(['accounts'], 'Portal activation request', trim($who) . ' sent payment proof ' . $data['payment_reference'], route('erp-activations'), 'unlock');

        return redirect()->route('portal-activation')->with('success', 'Request sent. Your portal opens as soon as the office confirms the payment.');
    }

    private function me(): ?array
    {
        return session('student_login') && session('student_enrollment') && session('student_type')
            ? ['source' => (string) session('student_type'), 'enrollment_no' => (string) session('student_enrollment'), 'name' => (string) session('student_name')]
            : null;
    }
}
