<?php

namespace App\Http\Controllers;

use App\Rules\ValidTurnstile;
use App\Support\Fellowship;
use App\Support\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Online Fellowship application on the website, like New Student online admission: the
 * applicant fills in the details and the payment made (QR / bank transfer, with the
 * screenshot), gets an application number, and checks the status with it. The admin
 * approves or rejects it in the admin dashboard.
 */
class FellowshipApplyController extends Controller
{
    public function form()
    {
        $courses = Fellowship::courses();
        $fees = $courses->mapWithKeys(fn ($c) => [$c => Fellowship::courseFee($c)]);
        $bank = \App\Models\BankDetail::first();

        return view('fellowship.apply.form', compact('courses', 'fees', 'bank'));
    }

    public function submit(Request $request)
    {
        if (trim((string) $request->input('website')) !== '') {   // hidden field: only robots fill it
            abort(422);
        }
        $rules = Fellowship::applicantRules(true, true) + [
            'payment_mode' => 'required|in:qr,bank_transfer',
            'payment_ref' => 'required_if:payment_mode,bank_transfer|nullable|string|max:100',
            'payment_date' => 'required|date|before_or_equal:today|after_or_equal:' . now()->subMonths(3)->toDateString(),
            'payment_bank' => 'nullable|string|max:255',
            'payment_proof' => 'required|file|mimes:png,jpg,jpeg,pdf|max:2048',
            'declaration' => 'accepted',
        ];
        if (Turnstile::active()) {
            $rules['cf-turnstile-response'] = ['required', new ValidTurnstile];
        }
        $data = $request->validate($rules, [
            'payment_ref.required_if' => 'Please enter the Transaction ID / UTR number.',
            'payment_proof.required' => 'Please upload the payment screenshot or receipt.',
            'declaration.accepted' => 'Please confirm that the details are true.',
            'cf-turnstile-response.required' => 'Please complete the "I am human" check.',
        ], Fellowship::applicantLabels() + ['payment_ref' => 'transaction ID / UTR', 'payment_date' => 'payment date', 'payment_proof' => 'payment screenshot']);
        unset($data['payment_proof']);
        $data = Fellowship::applicantColumns($data);

        $appNo = Fellowship::newApplicationNo();
        $id = DB::table('fellows')->insertGetId($data + [
            'application_no' => $appNo, 'source' => 'online',
            // Academic qualifications and their certificates (the same ground the
            // New Student admission form's Academic Qualification step covers).
            'academics' => Fellowship::academicsJson($request),
            'experience_document' => $request->hasFile('experience_document') ? $request->file('experience_document')->store('fellowship_docs', 'public') : null,
            'professional_document' => $request->hasFile('professional_document') ? $request->file('professional_document')->store('fellowship_docs', 'public') : null,
            'photo' => $request->file('photo')->store('fellows', 'public'),
            'signature' => $request->hasFile('signature') ? $request->file('signature')->store('fellows', 'public') : null,
            'aadhaar_doc' => $request->hasFile('aadhaar_doc') ? $request->file('aadhaar_doc')->store('fellowship_docs', 'public') : null,
            'cv_document' => $request->hasFile('cv_document') ? $request->file('cv_document')->store('fellowship_docs', 'public') : null,
            'payment_proof' => $request->file('payment_proof')->store('fellowship_docs', 'public'),
            'fee_amount' => Fellowship::courseFee($data['fellowship_course'] ?? null),
            'fellowship_type' => Fellowship::settings()['fellowship_type'],
            'status' => 'pending', 'created_by_type' => 'online',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        Fellowship::notifyNewApplication($id, $data['name'], $data['fellowship_course'] ?? null, 'Online');
        \App\Support\FormNotifier::submitted('Fellowship application', [
            'Application no.' => $appNo, 'Name' => $data['name'], 'Mobile' => $data['mobile'] ?? null, 'Email' => $data['email'] ?? null,
            'Fellowship' => $data['fellowship_course'] ?? null, 'Field' => $data['field'] ?? null, 'Paid by' => $data['payment_mode'] === 'qr' ? 'QR / UPI' : 'Bank transfer',
            'Transaction ID / UTR' => $data['payment_ref'] ?? null,
        ], $data['email'] ?? null, $data['name'], $appNo);

        return redirect()->route('fellowship-apply-done')->with('fellowship_app', ['no' => $appNo, 'name' => $data['name']]);
    }

    public function done()
    {
        $app = session('fellowship_app');
        if (!$app) {
            return redirect()->route('fellowship-apply');
        }

        return view('fellowship.apply.done', compact('app'));
    }

    /** Status with application number + mobile number (no login). */
    public function status(Request $request)
    {
        $no = strtoupper(trim((string) $request->query('application_no', '')));
        $mobile = preg_replace('/\D+/', '', (string) $request->query('mobile', ''));
        $fellow = null;
        $searched = $no !== '' || $mobile !== '';
        if ($no !== '' && strlen($mobile) >= 10) {
            $row = DB::table('fellows')->where('application_no', $no)->first();
            if ($row && substr(preg_replace('/\D+/', '', (string) $row->mobile), -10) === substr($mobile, -10)) {
                $fellow = $row;
            }
        }

        return view('fellowship.apply.status', compact('no', 'fellow', 'searched'));
    }
}
