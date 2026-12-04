<?php

namespace App\Http\Controllers;

use App\Models\ExamFormApplication;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Public Online Examination Form (/exam-form). The page is rendered by
 * HomeController@ExamForm; this controller takes the submitted form, keeps it
 * as an ExamFormApplication row and answers the page's status checker — the
 * same split the public affiliation form uses.
 */
class ExamFormController extends Controller
{
    /**
     * Rules for one submission. The browser checks the same things before
     * sending, but these are the authoritative ones:
     *   • names: letters and spaces only
     *   • mobile: exactly 10 digits
     *   • date of birth: at least 18 completed years
     *   • photograph / signature: JPG or JPEG, 100 KB max
     *   • ID proof / previous admit card / payment receipt: JPG or JPEG
     *     (100 KB) or PDF (300 KB)
     */
    public static function rules(): array
    {
        return [
            'department' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'course_other' => 'nullable|string|max:255',
            'exam_type' => 'required|string|max:100',
            'term' => 'required|string|max:100',
            'session' => 'required|string|max:100',
            'enroll' => 'required|string|max:100',
            'roll' => 'nullable|string|max:100',
            'center' => 'required|string|max:255',
            'center_code' => 'nullable|string|max:100',
            'exam_city' => 'nullable|string|max:100',
            'name' => ['required', 'string', 'max:255', 'regex:' . ExamFormApplication::NAME_PATTERN],
            'father' => ['required', 'string', 'max:255', 'regex:' . ExamFormApplication::NAME_PATTERN],
            'mother' => ['nullable', 'string', 'max:255', 'regex:' . ExamFormApplication::NAME_PATTERN],
            'dob' => 'required|date|before_or_equal:' . now()->subYears(ExamFormApplication::MIN_AGE)->toDateString(),
            'gender' => 'required|string|max:20',
            'mobile' => 'required|digits:10',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:1000',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pin' => 'nullable|string|max:10',
            'papers_json' => 'required|string',
            // QR / bank transfer need the transaction id and a receipt; "Pay Online Now"
            // (Razorpay, when connected) is paid right after the form is sent.
            'pay_mode' => 'required|in:' . implode(',', self::payModes()),
            'pay_ref' => 'required_unless:pay_mode,' . self::ONLINE_NOW . '|nullable|string|max:100',
            'fee_total' => 'nullable|numeric|min:0',
            'pay_state' => 'nullable|string|max:50',
            'txn_id' => 'nullable|string|max:100',
            'photo' => ['nullable', 'file', 'mimes:' . ExamFormApplication::PHOTO_MIMES, 'max:' . ExamFormApplication::maxKb('jpg')],
            'sign' => ['nullable', 'file', 'mimes:' . ExamFormApplication::PHOTO_MIMES, 'max:' . ExamFormApplication::maxKb('jpg')],
            'idproof' => array_merge(['nullable', 'file', 'mimes:' . ExamFormApplication::DOC_MIMES], [self::docSizeRule()]),
            'prev' => array_merge(['nullable', 'file', 'mimes:' . ExamFormApplication::DOC_MIMES], [self::docSizeRule()]),
            'pay_proof' => array_merge(['required_unless:pay_mode,' . self::ONLINE_NOW, 'nullable', 'file', 'mimes:' . ExamFormApplication::DOC_MIMES], [self::docSizeRule()]),
        ];
    }

    /** The payment option that opens Razorpay right after the form is sent. */
    public const ONLINE_NOW = 'Pay Online Now (UPI / Card / Net Banking)';

    public static function payModes(): array
    {
        $modes = ['Online Payment', 'Bank Transfer (NEFT/IMPS/UPI)'];
        if (\App\Support\Razorpay::enabled()) {
            array_unshift($modes, self::ONLINE_NOW);
        }

        return $modes;
    }

    /** Messages shown for the rules above. */
    public static function messages(): array
    {
        return [
            'required' => 'Please fill in :attribute.',
            'email' => ':attribute must be a valid email address.',
            'papers_json.required' => 'Add at least one paper you will appear for.',
            'name.regex' => 'Candidate\'s name may contain letters and spaces only.',
            'father.regex' => 'Father\'s name may contain letters and spaces only.',
            'mother.regex' => 'Mother\'s name may contain letters and spaces only.',
            'mobile.digits' => 'Mobile number must be exactly 10 digits.',
            'dob.before_or_equal' => 'The candidate must be at least 18 years old.',
            'photo.mimes' => 'Photograph must be a JPG/JPEG image.',
            'sign.mimes' => 'Signature must be a JPG/JPEG image.',
            'photo.max' => 'Photograph must be 100 KB or smaller.',
            'sign.max' => 'Signature must be 100 KB or smaller.',
            'idproof.mimes' => 'ID proof must be a JPG/JPEG image or a PDF.',
            'prev.mimes' => 'Previous admit card must be a JPG/JPEG image or a PDF.',
            'pay_proof.mimes' => 'Payment proof must be a JPG/JPEG image or a PDF.',
            'pay_proof.required_unless' => 'Upload the payment screenshot / receipt.',
            'pay_ref.required_unless' => 'Enter the transaction ID / UTR number.',
            'pay_mode.in' => 'Choose Online Payment or Bank Transfer.',
            'pay_ref.required' => 'Enter the transaction ID / UTR number.',
        ];
    }

    /**
     * Size cap by extension: JPG/JPEG 100 KB, PDF 300 KB. A closure so each
     * uploaded file is judged by its own type.
     */
    protected static function docSizeRule(): \Closure
    {
        return function ($attribute, $value, $fail) {
            if (!$value instanceof \Illuminate\Http\UploadedFile || !$value->isValid()) {
                return;
            }

            $extension = strtolower($value->getClientOriginalExtension() ?: (string) $value->extension());
            $maxKb = ExamFormApplication::maxKb($extension);

            if ($value->getSize() > $maxKb * 1024) {
                $label = $extension === 'pdf' ? 'PDF' : 'JPG/JPEG';
                $fail($label . ' files must be ' . ExamFormApplication::maxKbLabel($maxKb) . ' or smaller.');
            }
        };
    }

    /**
     * Store one submitted exam form. Answers land in `payload`, uploads in
     * `files` on the public disk, and the candidate gets the application
     * reference back so the page can show it and the status box can find it.
     */
    public function Store(Request $request)
    {
        $data = $request->validate(static::rules(), static::messages());

        // A custom course name replaces "Other" before anything is stored, so
        // the admin list never shows a bare "Other".
        $course = trim((string) ($data['course'] ?? ''));
        if ($course === 'Other') {
            $course = trim((string) ($data['course_other'] ?? '')) ?: 'Other';
        }

        // Papers are sent as JSON from the repeater; keep the structured list
        // and a readable one-line summary for the payload.
        $papers = json_decode((string) $data['papers_json'], true);
        $papers = is_array($papers) ? array_values(array_filter(array_map(function ($paper) {
            if (!is_array($paper)) {
                return null;
            }

            $paper = array_filter([
                'code' => trim((string) ($paper['code'] ?? '')),
                'name' => trim((string) ($paper['name'] ?? '')),
                'type' => trim((string) ($paper['type'] ?? '')),
            ], fn ($value) => $value !== '');

            return isset($paper['name']) ? $paper : null;
        }, $papers))) : [];

        $payload = [];
        foreach (ExamFormApplication::fieldLabels() as $key => $label) {
            if ($key === 'papers' || $key === 'txn_id') {
                continue;
            }
            $value = $data[$key] ?? null;
            if (is_scalar($value) && trim((string) $value) !== '') {
                $payload[$key] = trim((string) $value);
            }
        }

        if ($course !== '') {
            $payload['course'] = $course;
        }
        unset($payload['course_other']);

        if ($papers) {
            $payload['papers'] = $papers;
            $payload['papers_summary'] = collect($papers)->map(function ($paper) {
                return implode(' – ', array_filter([$paper['code'] ?? '', $paper['name'] ?? '', $paper['type'] ?? '']));
            })->implode(' | ');
        }

        if (trim((string) ($data['txn_id'] ?? '')) !== '') {
            $payload['txn_id'] = trim((string) $data['txn_id']);
        }

        // Charge from the papers and the amounts on the admin content page,
        // never from the total the browser sent — changing a fee card changes
        // what is stored here too.
        $rates = \App\Models\ExamFormContent::feeRates();
        $theoryPapers = count(array_filter($papers, fn ($paper) => ($paper['type'] ?? '') === 'Theory'));
        $practicalPapers = count($papers) - $theoryPapers;
        $feeTotal = $theoryPapers * $rates['theory'] + $practicalPapers * $rates['practical'] + $rates['processing'];
        $payload['fee_total'] = rtrim(rtrim(number_format($feeTotal, 2, '.', ''), '0'), '.');

        $payOnline = ($payload['pay_mode'] ?? '') === self::ONLINE_NOW;
        $application = ExamFormApplication::create([
            'reference' => ExamFormApplication::makeReference(),
            'name' => $payload['name'] ?? null,
            'mobile' => $payload['mobile'] ?? null,
            'email' => $payload['email'] ?? null,
            'enrollment_no' => $payload['enroll'] ?? null,
            'department' => $payload['department'] ?? null,
            'course' => $course ?: null,
            'exam_type' => $payload['exam_type'] ?? null,
            'term' => $payload['term'] ?? null,
            'session' => $payload['session'] ?? null,
            'center' => $payload['center'] ?? null,
            'fee_total' => $feeTotal,
            'pay_mode' => $payload['pay_mode'] ?? null,
            // Nothing is paid-and-confirmed inside the form any more: the
            // receipt is checked by the Council, so it starts unverified.
            'pay_state' => $payOnline ? 'awaiting_online_payment' : 'pending_verification',
            'payload' => $payload,
            'status' => 'pending',
        ]);

        // Uploads are stored per application so the admin review can list and
        // download exactly what was sent with this form.
        $files = [];
        foreach (array_keys(ExamFormApplication::fileLabels()) as $key) {
            if (!$request->hasFile($key)) {
                continue;
            }
            $uploaded = $request->file($key);
            foreach (is_array($uploaded) ? $uploaded : [$uploaded] as $file) {
                if ($file && $file->isValid()) {
                    $files[$key][] = $file->store('exam-form-documents/' . $application->id, 'public');
                }
            }
        }

        if ($files) {
            $application->files = $files;
            $application->save();
        }

        \App\Support\FormNotifier::submitted('Examination form', [
            'Name' => $application->name,
            'Mobile' => $application->mobile,
            'Email' => $application->email,
            'Enrollment no.' => $application->enrollment_no,
            'Course' => $application->course,
            'Exam' => trim($application->exam_type . ' ' . $application->term),
            'Session' => $application->session,
            'Centre' => $application->center,
            'Fee' => 'Rs. ' . $payload['fee_total'] . ' (' . $application->pay_mode . ($payOnline ? ', to be paid online now' : ', receipt to be verified') . ')',
        ], $application->email, $application->name, $application->reference);

        return response()->json([
            'status' => 200,
            'message' => 'Your examination form has been received.',
            'reference' => $application->reference,
            'pay_online' => $payOnline,
        ]);
    }

    /**
     * Look up one application for the page's "Check Status" box. Both the
     * reference and the last ten digits of the mobile number must match, so a
     * reference alone cannot reveal someone else's form.
     */
    public function Status(Request $request)
    {
        $reference = trim((string) $request->query('ref', ''));
        $mobile = preg_replace('/\D/', '', (string) $request->query('mobile', ''));

        $application = ExamFormApplication::where('reference', $reference)->first();
        $storedMobile = preg_replace('/\D/', '', (string) ($application->mobile ?? ''));

        if (!$application || strlen($mobile) < 10 || substr($mobile, -10) !== substr($storedMobile, -10)) {
            return response()->json(['error' => true, 'message' => 'No application found for that reference and mobile number.'], 404);
        }

        return response()->json($application->statusPayload());
    }

    /**
     * Download one submitted exam form as a PDF — the form with its answers,
     * not the web page around it. Access is gated by the same reference +
     * mobile check the status box uses, so a reference alone can't fetch
     * someone else's form.
     */
    public function Print(Request $request)
    {
        $reference = trim((string) $request->query('ref', ''));
        $mobile = preg_replace('/\D/', '', (string) $request->query('mobile', ''));

        $application = ExamFormApplication::where('reference', $reference)->first();
        $storedMobile = preg_replace('/\D/', '', (string) ($application->mobile ?? ''));

        if (!$application || strlen($mobile) < 10 || substr($mobile, -10) !== substr($storedMobile, -10)) {
            abort(404, 'No application found for that reference and mobile number.');
        }

        $pdf = Pdf::loadView('exam-form-print', [
            'application' => $application,
        ]);

        return $pdf->download('Examination-Form-' . $application->reference . '.pdf');
    }
}
