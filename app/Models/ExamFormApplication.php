<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One submitted "Online Examination Form" (Navbar → Student Support → online
 * exam form fill up). The public /exam-form form posts here; the whole form is
 * kept in `payload` (one key per field) and every upload in `files`
 * (field key => stored path), so the admin review pane renders a submission
 * without a column per question.
 *
 * Unlike affiliation, approving an application changes nothing else — the
 * candidate's records are already in the academics tables; the exam form only
 * records which papers they will appear for and how they paid.
 */
class ExamFormApplication extends Model
{
    protected $table = 'exam_form_applications';

    /** Pending → Approved / Rejected. */
    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    /**
     * Uploads this form takes. Photograph and signature are images only;
     * the ID proof, previous admit card and payment receipt may also be a PDF.
     * The page's accept attributes and its browser checks read these too.
     */
    public const PHOTO_MIMES = 'jpg,jpeg';
    public const DOC_MIMES = 'pdf,jpg,jpeg';
    public const PHOTO_ACCEPT = '.jpg,.jpeg';
    public const DOC_ACCEPT = '.pdf,.jpg,.jpeg';

    /** Size caps in KB per file type: images 100 KB, PDF 300 KB. */
    public const MAX_KB = [
        'jpg' => 100,
        'jpeg' => 100,
        'pdf' => 300,
    ];
    public const DEFAULT_MAX_KB = 300;

    /** Hints shown under the upload fields. */
    public const PHOTO_HINT = 'JPG/JPEG only, max 100 KB';
    public const DOC_HINT = 'JPG/JPEG max 100 KB · PDF max 300 KB';

    /** Names: letters and spaces only — no digits, no punctuation. */
    public const NAME_PATTERN = '/^[A-Za-z][A-Za-z ]*$/';
    public const NAME_HINT = 'Letters and spaces only';

    /** Applicant age floor, in completed years. */
    public const MIN_AGE = 18;

    /** Size cap (KB) for one file extension. */
    public static function maxKb(string $extension): int
    {
        return self::MAX_KB[strtolower($extension)] ?? self::DEFAULT_MAX_KB;
    }

    /** Human form of a KB cap, e.g. 100 → "100 KB", 3072 → "3 MB". */
    public static function maxKbLabel(int $kb): string
    {
        return $kb % 1024 === 0 ? ($kb / 1024) . ' MB' : $kb . ' KB';
    }

    protected $fillable = [
        'reference',
        'name',
        'mobile',
        'email',
        'enrollment_no',
        'department',
        'course',
        'exam_type',
        'term',
        'session',
        'center',
        'fee_total',
        'pay_mode',
        'pay_state',
        'payload',
        'files',
        'status',
        'review_note',
        'approved_at',
        'rejected_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'files' => 'array',
        'fee_total' => 'decimal:2',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    /**
     * Flat key => label map for everything the form sends. The public form
     * builds its fields from the same names, and the admin review pane prints
     * these labels, so a renamed question only needs changing here.
     */
    public static function fieldLabels(): array
    {
        return [
            'department' => 'Department',
            'course' => 'Course / Programme',
            'exam_type' => 'Examination Type',
            'term' => 'Semester / Year',
            'session' => 'Examination / Session',
            'enroll' => 'Enrollment / Registration No.',
            'roll' => 'Roll No.',
            'center' => 'Study Center Name',
            'center_code' => 'Study Center Code',
            'exam_city' => 'Preferred Exam Center City',
            'name' => "Candidate's Name",
            'father' => "Father's Name",
            'mother' => "Mother's Name",
            'dob' => 'Date of Birth',
            'gender' => 'Gender',
            'mobile' => 'Mobile No.',
            'email' => 'Email Address',
            'address' => 'Address',
            'city' => 'City',
            'state' => 'State',
            'pin' => 'PIN Code',
            'papers' => 'Papers / Subjects',
            'pay_mode' => 'Payment Mode',
            'pay_ref' => 'Transaction ID / UTR Number',
            'fee_total' => 'Total Fee (Rs.)',
            'pay_state' => 'Payment Status',
            'txn_id' => 'Transaction ID',
        ];
    }

    /** Upload fields on the form: key => label. */
    public static function fileLabels(): array
    {
        return [
            'photo' => 'Passport-size Photograph',
            'sign' => 'Signature',
            'idproof' => 'Photo ID Proof',
            'prev' => 'Previous Admit Card / Marksheet',
            'pay_proof' => 'Payment Receipt / Proof',
        ];
    }

    /** Application number handed to the candidate, e.g. GAHSC-EXM-2026-482913. */
    public static function makeReference(): string
    {
        $year = now()->format('Y');

        do {
            $reference = ('' . org_short('GAHSC') . '-EXM-') . $year . '-' . str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    /** Human label for the stored status key. */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    /** The page stores paid_online / pending_verification; show them readably. */
    public function payStateLabel(): string
    {
        return match ((string) $this->pay_state) {
            'paid_online' => 'Paid online',
            'awaiting_online_payment' => 'Waiting for online payment',
            'pending_verification' => 'Pending verification',
            default => (string) $this->pay_state,
        };
    }

    /** One stored form value. */
    public function value(string $key): ?string
    {
        $value = $this->payload[$key] ?? null;

        return is_scalar($value) ? (string) $value : null;
    }

    /** Stored document paths for one field, always as a list. */
    public function filesFor(string $key): array
    {
        $files = $this->files[$key] ?? [];

        return is_array($files) ? array_values(array_filter($files)) : array_filter([$files]);
    }

    /** The stored files as [key => paths]. */
    public function allFiles(): array
    {
        $result = [];
        foreach ((array) $this->files as $key => $paths) {
            $paths = is_array($paths) ? array_values(array_filter($paths)) : array_filter([$paths]);
            if ($paths) {
                $result[$key] = $paths;
            }
        }

        return $result;
    }

    /** Papers are stored as a list of {code, name, type}. */
    public function papers(): array
    {
        $papers = $this->payload['papers'] ?? [];

        return is_array($papers) ? array_values($papers) : [];
    }

    public function approve(?string $note = null): void
    {
        $this->status = 'approved';
        $this->review_note = $note ?: $this->review_note;
        $this->approved_at = now();
        $this->rejected_at = null;
        $this->save();
    }

    public function reject(?string $note = null): void
    {
        $this->status = 'rejected';
        $this->review_note = $note ?: $this->review_note;
        $this->rejected_at = now();
        $this->approved_at = null;
        $this->save();
    }

    /** Payload the admin review pane renders. */
    public function reviewPayload(): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'enrollment_no' => $this->enrollment_no,
            'department' => $this->department,
            'course' => $this->course,
            'exam_type' => $this->exam_type,
            'term' => $this->term,
            'session' => $this->session,
            'center' => $this->center,
            'fee_total' => $this->fee_total,
            'pay_mode' => $this->pay_mode,
            'pay_state' => $this->payStateLabel(),
            'submitted_at' => $this->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            'decided_at' => ($this->approved_at ?? $this->rejected_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            'review_note' => $this->review_note,
            'payload' => $this->payload ?? [],
            'papers' => $this->papers(),
            'files' => $this->allFiles(),
        ];
    }

    /**
     * What the public "Check Status" box receives for one application: the
     * same shape the page already renders, with the stage derived from the
     * status and the payment state.
     */
    public function statusPayload(): array
    {
        $paid = stripos((string) $this->pay_state, 'paid') === 0;

        if ($this->status === 'approved') {
            $stage = 3;
            $status = 'Approved';
        } elseif ($this->status === 'rejected') {
            $stage = 0;
            $status = 'Rejected';
        } else {
            $stage = $paid ? 1 : 0;
            $status = $paid ? 'Submitted – Form Verification Pending'
                : ($this->pay_state === 'awaiting_online_payment' ? 'Submitted – Online Payment Not Done Yet' : 'Submitted – Payment Verification Pending');
        }

        return [
            'ref' => $this->reference,
            'status' => $status,
            'stage' => $stage,
            'remarks' => (string) $this->review_note,
            'name' => $this->name,
            'father' => $this->value('father'),
            'enroll' => $this->enrollment_no,
            'department' => $this->department,
            'course' => $this->course,
            'exam_type' => $this->exam_type,
            'term' => $this->term,
            'session' => $this->session,
            'center' => $this->center,
            'papers' => $this->papers(),
            'fee_total' => (float) $this->fee_total,
            'pay_mode' => $this->pay_mode,
            'pay_state' => $this->payStateLabel(),
            'txn' => $this->value('txn_id') ?: $this->value('pay_ref'),
            'mobile' => $this->mobile,
            'submitted' => $this->created_at?->toIso8601String(),
            'can_pay_online' => $this->pay_state === 'awaiting_online_payment' && $this->status === 'pending' && \App\Support\Razorpay::enabled(),
        ];
    }
}
