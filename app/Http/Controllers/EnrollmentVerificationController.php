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
     * Public status check page: enter the application number to see whether
     * the request is pending, approved or rejected (mirrors the pledge
     * certificate download step).
     */
    public function statusPage()
    {
        return view('studentsupport.enrollment-verification-status');
    }

    /**
     * Store a new enrollment verification request.
     *
     * Flow (same as pledge): applicant fills the form, pays unless the
     * relationship is a government employer, the row is created as pending and
     * the admin approves / rejects it from the admin panel. The applicant gets
     * an APPLICATION NUMBER (EVA + 7 digits) right away; the REFERENCE NUMBER
     * (EVF + 7 digits) is issued only when the admin approves.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request), $this->messages());

        // ONLY government applicants are exempt. Everyone else (self, father /
        // mother, private employer, other) must pay.
        $isFree = EnrollmentVerification::isFreeRelationship($data['relationship']);
        $needsEmployer = EnrollmentVerification::needsEmployerDetails($data['relationship']);

        $row = [
            'application_no' => $this->makeVerificationApplicationNo(),
            'ref_no' => null, // issued by the admin on approval
            'applicant_name' => $data['applicant_name'],
            'relationship' => $data['relationship'],
            'organisation_name' => $needsEmployer ? ($data['organisation_name'] ?? null) : null,
            'designation' => $needsEmployer ? ($data['designation'] ?? null) : null,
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

        \App\Support\FormNotifier::submitted('enrollment verification request', [
            'Application no.' => $row['application_no'],
            'Applicant' => $row['applicant_name'],
            'Organisation' => $row['organisation_name'] ?? null,
            'Email' => $row['email'],
            'Candidate' => $row['candidate_name'],
        ], $row['email'], $row['applicant_name'], $row['application_no']);

        return back()->with('verification_success', 'Your enrollment verification request has been submitted successfully! Your application number is ' . $row['application_no'] . ' — please keep it safe. You can track your request from the Check Status tab. The request is now pending for admin approval.');
    }

    /**
     * AJAX: look up a student's name from an enrollment number across every
     * student section — old students (2 tables), student 22-26 (2 tables) and
     * new students (admin / institute / online).
     */
    public function studentName(Request $request)
    {
        $request->validate(['enrollment_no' => 'required|string']);

        $student = $this->findStudentByEnrollment(trim($request->enrollment_no));

        if (!$student) {
            return response()->json([
                'status' => 404,
                'found' => false,
                'message' => 'No student found with this enrollment number.',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'found' => true,
            'name' => $student['name'],
            'section' => $student['section'],
            'enrollment_no' => $student['enrollment_no'],
        ]);
    }

    /**
     * AJAX: check verification status by application number.
     */
    public function statusCheck(Request $request)
    {
        $request->validate(
            ['application_no' => 'required|string'],
            ['application_no.required' => 'Please enter your application number.'],
        );

        $applicationNo = trim($request->application_no);
        $verification = EnrollmentVerification::where('application_no', $applicationNo)->first();

        if (!$verification) {
            return response()->json([
                'status' => 404,
                'message' => 'No enrollment verification request found with this application number.',
            ], 404);
        }

        if ($verification->status === 'rejected') {
            return response()->json([
                'status' => 200,
                'state' => 'rejected',
                'application_no' => $verification->application_no,
                'message' => 'Your enrollment verification request was rejected.',
                'reason' => $verification->rejected_reason,
            ]);
        }

        if ($verification->status === 'approved') {
            return response()->json([
                'status' => 200,
                'state' => 'approved',
                'application_no' => $verification->application_no,
                'ref_no' => $verification->ref_no,
                'candidate_name' => $verification->candidate_name,
                'message' => 'Congratulations! Your enrollment verification request is approved.',
                'delivery_notes' => $this->deliveryNotes($verification),
            ]);
        }

        return response()->json([
            'status' => 200,
            'state' => 'pending',
            'application_no' => $verification->application_no,
            'message' => 'Your enrollment verification request is pending approval.',
        ]);
    }

    /**
     * Delivery time note shown to an approved applicant: by mail takes
     * 15 working days, by post 30 working days (and both if both ticked).
     */
    private function deliveryNotes(EnrollmentVerification $verification): array
    {
        $notes = [];
        if ($verification->send_via_mail) {
            $notes[] = 'As you selected delivery by mail (email), it will take 15 working days.';
        }
        if ($verification->send_via_post) {
            $notes[] = 'As you selected delivery by post, it will take 30 working days.';
        }

        return $notes;
    }

    /**
     * Resolve a student record (name + section) by enrollment number.
     * Order: old students → 22-26 students → new students.
     */
    private function findStudentByEnrollment(string $enrollmentNo): ?array
    {
        if ($enrollmentNo === '') {
            return null;
        }

        // Old students (2 legacy tables).
        foreach ([
            \App\Models\OldStudentfromNew::class,
            \App\Models\OldStudentfromInstituteNew::class,
        ] as $model) {
            $row = $model::where('enrollment_no', $enrollmentNo)->first();
            if ($row) {
                return [
                    'name' => $row->old_name,
                    'section' => 'Old Student',
                    'enrollment_no' => $row->enrollment_no,
                ];
            }
        }

        // Student 22-26 (2 tables).
        foreach ([
            \App\Models\OldStudentfromNew226::class,
            \App\Models\OldStudentfromInstituteNew226::class,
        ] as $model) {
            $row = $model::where('enrollment_no', $enrollmentNo)->first();
            if ($row) {
                return [
                    'name' => $row->old_name,
                    'section' => 'Student 22-26',
                    'enrollment_no' => $row->enrollment_no,
                ];
            }
        }

        // New students — admin / institute records.
        foreach ([
            \App\Models\StudentPersonalDetails::class,
            \App\Models\InstituteStudentPersonalDetails::class,
        ] as $model) {
            $row = $model::where('applicant_enrollment_no', $enrollmentNo)->first();
            if ($row) {
                return [
                    'name' => trim(($row->applicant_first_name ?? '') . ' ' . ($row->applicant_last_name ?? '')),
                    'section' => 'New Student',
                    'enrollment_no' => $row->applicant_enrollment_no,
                ];
            }
        }

        // New students — online applications.
        $row = \App\Models\OnlineApplication::where('online_applicant_enrollment_no', $enrollmentNo)->first();
        if ($row) {
            return [
                'name' => $row->online_applicant_name,
                'section' => 'New Student',
                'enrollment_no' => $row->online_applicant_enrollment_no,
            ];
        }

        return null;
    }

    /**
     * Validation rules. Payment rules are only applied when the applicant is
     * actually charged (non-government relationship and a fee configured).
     */
    private function rules(Request $request): array
    {
        $rules = [
            'applicant_name' => 'required|min:2',
            'relationship' => ['required', Rule::in(array_keys(EnrollmentVerification::RELATIONSHIPS))],
            // Private / government employers must give their organisation + designation.
            'organisation_name' => 'nullable|required_if:relationship,' . EnrollmentVerification::RELATIONSHIP_PRIVATE_EMPLOYER . ',' . EnrollmentVerification::RELATIONSHIP_GOVERNMENT_EMPLOYER . '|string|max:255',
            'designation' => 'nullable|required_if:relationship,' . EnrollmentVerification::RELATIONSHIP_PRIVATE_EMPLOYER . ',' . EnrollmentVerification::RELATIONSHIP_GOVERNMENT_EMPLOYER . '|string|max:255',
            'email' => 'required|email',
            'verification_for' => ['required', Rule::in([
                EnrollmentVerification::FOR_EDUCATION,
                EnrollmentVerification::FOR_JOB,
            ])],
            'verification_document' => 'required|mimes:pdf|max:2048',
            'mobile_no' => 'required|numeric|digits:10',
            'candidate_name' => 'required|min:2',
            // The enrollment number must resolve to a real student (old / 22-26 /
            // new) — a wrong enrollment number blocks the whole submission.
            'enrollment_no' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!$this->findStudentByEnrollment(trim((string) $value))) {
                        $fail('No student found with this enrollment number. Please enter a valid enrollment number.');
                    }
                },
            ],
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
            'organisation_name.required_if' => 'Please enter the organisation name.',
            'designation.required_if' => 'Please enter your designation.',
            'email.required' => 'Please enter the email address.',
            'email.email' => 'Please enter a valid email address.',
            'verification_for.required' => 'Please select what the verification is required for.',
            'verification_for.in' => 'Please select a valid verification type.',
            'verification_document.required' => 'Please upload the verification document.',
            'verification_document.mimes' => 'Verification document must be a PDF file (all marksheets and certificates in PDF).',
            'verification_document.max' => 'Verification document size should not be more than 2 MB.',
            'mobile_no.required' => 'Please enter your mobile number.',
            'mobile_no.numeric' => 'Mobile number should be numeric.',
            'mobile_no.digits' => 'Please enter your 10 digit mobile number.',
            'candidate_name.required' => 'Please enter the name of the candidate whose verification is sought.',
            'candidate_name.min' => 'Please enter the full name of the candidate.',
            'enrollment_no.required' => 'Please enter the enrollment number.',
            'marksheet_degree_no.required' => 'Please enter the final marksheet / certificate number.',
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
     * Payment is skipped ONLY for government applicants — self, father/mother,
     * private-employer and other requests must pay.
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
     * Generate a unique application number: EVA + 7 random digits.
     */
    private function makeVerificationApplicationNo(): string
    {
        do {
            $no = 'EVA' . random_int(1000000, 9999999);
        } while (EnrollmentVerification::where('application_no', $no)->exists());

        return $no;
    }
}
