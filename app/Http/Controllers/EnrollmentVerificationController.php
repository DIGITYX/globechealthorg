<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentVerification;
use App\Models\EnrollmentVerificationSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentVerificationController extends Controller
{
    /**
     * Public enrollment verification page (Student Support navbar link):
     * the form plus the bank / QR payment block, mirroring the pledge form.
     */
    public function index()
    {
        $bankDetails = \App\Models\BankDetail::first();
        $feeAmount = EnrollmentVerificationSetting::fee();

        return view('studentsupport.enrollment-verification', compact('bankDetails', 'feeAmount'));
    }

    /**
     * Store a new enrollment verification request.
     *
     * Flow (same as pledge): applicant fills the form, pays unless the
     * relationship is a government employer, the row is created as pending
     * and the admin approves / rejects it from the admin panel. Every request
     * gets a unique reference number (EVF + 7 digits).
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request), $this->messages());

        // ONLY government applicants are exempt. Everyone else (self, father /
        // mother, private employer) must always pay.
        $isFree = EnrollmentVerification::isFreeRelationship($data['relationship']);

        $row = [
            'ref_no' => $this->uniqueRefNo(),
            'applicant_name' => $data['applicant_name'],
            'relationship' => $data['relationship'],
            'email' => $data['email'],
            'verification_for' => $data['verification_for'],
            'mobile_no' => $data['mobile_no'],
            'candidate_name' => $data['candidate_name'],
            'enrollment_no' => $data['enrollment_no'],
            'marksheet_degree_no' => $data['marksheet_degree_no'],
            'address' => $data['address'],
            'send_via_mail' => $request->boolean('send_via_mail'),
            'send_via_post' => $request->boolean('send_via_post'),
            'fee_amount' => $isFree ? 0 : $this->feeAmount(),
            'payment_status' => $isFree ? 'not_required' : 'submitted',
            'payment_mode' => $isFree ? null : ($data['payment_mode'] ?? null),
            'payment_transaction_id' => $isFree ? null : ($data['payment_transaction_id'] ?? null),
            'status' => 'pending',
        ];

        if ($request->hasFile('verification_document')) {
            $row['verification_document'] = $request->file('verification_document')->store('enrollment-verifications', 'public');
        }
        if ($request->hasFile('id_proof')) {
            $row['id_proof'] = $request->file('id_proof')->store('enrollment-verifications', 'public');
        }
        if (!$isFree && $request->hasFile('payment_document')) {
            $row['payment_document'] = $request->file('payment_document')->store('enrollment-verifications', 'public');
        }

        EnrollmentVerification::create($row);

        return back()->with('verification_success', 'Your enrollment verification request has been submitted successfully! Your reference number is ' . $row['ref_no'] . ' — please keep it safe. The request is now pending for admin approval.');
    }

    /**
     * Validation rules. Payment rules are only applied when the applicant is
     * actually charged (non-government relationship and a fee configured).
     */
    private function rules(Request $request): array
    {
        $rules = [
            'applicant_name' => 'required|min:2',
            'relationship' => ['required', Rule::in([
                EnrollmentVerification::RELATIONSHIP_SELF,
                EnrollmentVerification::RELATIONSHIP_PARENT,
                EnrollmentVerification::RELATIONSHIP_PRIVATE_EMPLOYER,
                EnrollmentVerification::RELATIONSHIP_GOVERNMENT_EMPLOYER,
            ])],
            'email' => 'required|email',
            'verification_for' => ['required', Rule::in([
                EnrollmentVerification::FOR_EDUCATION,
                EnrollmentVerification::FOR_JOB,
            ])],
            'verification_document' => 'required|mimes:jpg,jpeg,png|max:1024',
            'mobile_no' => 'required|numeric|digits:10',
            'candidate_name' => 'required|min:2',
            'enrollment_no' => 'required',
            'marksheet_degree_no' => 'required|string|max:100',
            'id_proof' => 'required|mimes:jpg,jpeg,png|max:1024',
            'address' => 'required|min:5',
        ];

        // At least one delivery tick box must be ticked — either one alone or
        // both together are fine. `$request->boolean()` normalises every shape
        // an unticked checkbox can take (absent, null, "0"), because Laravel's
        // `accepted` rule would fail on a key that is present but null.
        $mailTicked = $request->boolean('send_via_mail');
        $postTicked = $request->boolean('send_via_post');

        if (!$mailTicked && !$postTicked) {
            $rules['send_via_mail'] = ['required'];
        } else {
            if ($mailTicked) {
                $rules['send_via_mail'] = ['accepted'];
            }
            if ($postTicked) {
                $rules['send_via_post'] = ['accepted'];
            }
        }

        // Government applicants are always exempt from payment.
        if (!$this->requiresPayment($request)) {
            return $rules;
        }

        // Everyone else must pay — if the admin has not configured the fee yet
        // the request is refused outright instead of going through unpaid.
        if ($this->feeAmount() <= 0) {
            $rules['relationship'][] = function ($attribute, $value, $fail) {
                $fail('The verification fee is not configured yet, so this request cannot be submitted. Please try again later or contact the office.');
            };

            return $rules;
        }

        return $rules + [
            'payment_mode' => 'required|in:qr,bank_transfer',
            'payment_transaction_id' => [
                // Mandatory for every paying applicant, in both QR and bank mode
                // (the field is marked required on the form as well).
                'required', 'string', 'max:100',
                // Unique among pending/approved requests; a rejected request frees the transaction id
                Rule::unique('enrollment_verifications', 'payment_transaction_id')->whereNotIn('status', ['rejected']),
            ],
            'payment_document' => 'required|mimes:png,jpg,jpeg,pdf|max:1024',
        ];
    }

    /** Human friendly validation messages, matching the pledge form tone. */
    private function messages(): array
    {
        return [
            'applicant_name.required' => 'Please enter the applicant name.',
            'applicant_name.min' => 'Please enter the full name of the applicant.',
            'relationship.required' => 'Please select your relationship with the candidate.',
            'relationship.in' => 'Please select a valid relationship with the candidate.',
            'email.required' => 'Please enter the email address.',
            'email.email' => 'Please enter a valid email address.',
            'verification_for.required' => 'Please select what the verification is required for.',
            'verification_for.in' => 'Please select a valid verification type.',
            'verification_document.required' => 'Please upload the verification document.',
            'verification_document.mimes' => 'Verification document must be a JPG, JPEG or PNG image.',
            'verification_document.max' => 'Verification document size should not be more than 1 MB.',
            'mobile_no.required' => 'Please enter your mobile number.',
            'mobile_no.numeric' => 'Mobile number should be numeric.',
            'mobile_no.digits' => 'Please enter your 10 digit mobile number.',
            'candidate_name.required' => 'Please enter the name of the candidate whose verification is sought.',
            'candidate_name.min' => 'Please enter the full name of the candidate.',
            'enrollment_no.required' => 'Please enter the enrollment number.',
            'marksheet_degree_no.required' => 'Please enter the marksheet / degree number.',
            'id_proof.required' => 'Please upload the ID proof of the applicant.',
            'id_proof.mimes' => 'ID proof must be a JPG, JPEG or PNG image.',
            'id_proof.max' => 'ID proof size should not be more than 1 MB.',
            'address.required' => 'Please enter your address.',
            'address.min' => 'Please enter a complete address.',
            'send_via_mail.required' => 'Please tick how you want the verification — by mail (email), by post on the above address, or both.',
            'send_via_mail.required_without' => 'Please tick how you want the verification — by mail or by post.',
            'send_via_post.required_without' => 'Please tick how you want the verification — by mail or by post.',
            'send_via_mail.accepted' => 'Please tick the delivery option to continue.',
            'send_via_post.accepted' => 'Please tick the delivery option to continue.',
            'payment_mode.required' => 'Please select a payment option.',
            'payment_mode.in' => 'Invalid payment mode.',
            'payment_transaction_id.required' => 'Please enter Transaction ID / UTR Number.',
            'payment_transaction_id.max' => 'Transaction ID / UTR Number should not exceed 100 characters.',
            'payment_transaction_id.unique' => 'This Transaction ID / UTR Number has already been used. Please enter a valid one.',
            'payment_document.required' => 'Please upload payment screenshot/receipt.',
            'payment_document.mimes' => 'Payment document must be PNG, JPG, JPEG, or PDF.',
            'payment_document.max' => 'Payment document size must not exceed 1 MB.',
        ];
    }

    /**
     * Payment is skipped ONLY for government applicants — self, father/mother
     * and private-employer requests must always be paid.
     */
    private function requiresPayment(Request $request): bool
    {
        return !EnrollmentVerification::isFreeRelationship($request->input('relationship'));
    }

    /** Current configured fee as a float. */
    private function feeAmount(): float
    {
        return EnrollmentVerificationSetting::fee();
    }

    /**
     * Generate a unique reference number: EVF + 7 random digits,
     * following the pledge number pattern (PLD + 7 digits).
     */
    private function uniqueRefNo(): string
    {
        do {
            $no = 'EVF' . random_int(1000000, 9999999);
        } while (EnrollmentVerification::where('ref_no', $no)->exists());

        return $no;
    }
}
