<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

/**
 * One submitted "Application for Affiliation" (Institute Zone → online
 * affiliation). The public multi-step form is generated from steps() below, so
 * the form, the server-side validation and the admin review all read the same
 * field list instead of keeping three copies of it.
 *
 * Approving an application creates the institute in `add_institute` (exactly
 * what the admin's own "add institute" form does), which is why an approved
 * application then appears under View Institute.
 */
class AffiliationApplication extends Model
{
    protected $table = 'affiliation_applications';

    /** Pending → Approved / Rejected. */
    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    /** Documents may only be a PDF or a JPG/JPEG image (no PNG, no Word, no ZIP). */
    public const DOC_MIMES = 'pdf,jpg,jpeg';
    public const DOC_ACCEPT = '.pdf,.jpg,.jpeg';

    /**
     * Upload size cap in KB per file extension. Anything not listed here
     * keeps the default, so the browser check, the server rule and the hint
     * under every upload field all read the same numbers. Nothing on this
     * form is ever 5 MB.
     */
    public const MAX_KB = [
        'jpg' => 100,
        'jpeg' => 100,
        'pdf' => 300,
    ];
    /** Safety net for an extension that slips past the mime check. */
    public const DEFAULT_MAX_KB = 300;

    /** Hint shown under the document upload fields. */
    public const DOC_SIZE_HINT = 'JPG/JPEG max 100 KB · PDF max 300 KB';
    /** Hint under the head's photograph (images only). */
    public const PHOTO_SIZE_HINT = 'JPG/JPEG max 100 KB';
    /** Hint under the institute logo upload (images only). */
    public const LOGO_SIZE_HINT = 'JPG/JPEG max 100 KB';


    /** Size cap (KB) enforced for one file extension. */
    public static function maxKb(string $extension): int
    {
        return self::MAX_KB[strtolower($extension)] ?? self::DEFAULT_MAX_KB;
    }

    /** Human form of a KB cap, e.g. 100 → "100 KB", 5120 → "5 MB". */
    public static function maxKbLabel(int $kb): string
    {
        return $kb % 1024 === 0 ? ($kb / 1024) . ' MB' : $kb . ' KB';
    }

    protected $fillable = [
        'reference',
        'org_name',
        'email',
        'phone',
        'state',
        'head_name',
        'payload',
        'files',
        'status',
        'is_read',
        'review_note',
        'institute_id',
        'approved_at',
        'rejected_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'files' => 'array',
        'is_read' => 'boolean',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    /** Infrastructure table rows: key => label. */
    public static function infraRows(): array
    {
        return [
            'office' => 'Office Room',
            'theory' => 'Theory Room',
            'practical' => 'Practical Room',
            'lab' => 'Laboratory',
            'staffroom' => 'Staff Room',
            'library' => 'Library',
            'reception' => 'Reception',
            'toilet' => 'Toilet',
            'waiting' => 'Waiting Room',
            'other' => 'Any Other',
        ];
    }

    /** Infrastructure table columns: key => label. */
    public static function infraCols(): array
    {
        return [
            'rooms' => 'No. of Rooms',
            'seats' => 'Seating Capacity',
            'area' => 'Total Area (sq. ft.)',
        ];
    }

    /**
     * The form, step by step. Every entry is one of:
     *   field   — k (key), l (label), t (type), r (required), w (full width),
     *             uc (force upper case), h (hint), o (options), acc (accept),
     *             multi (several files), s (show only when "key=value")
     *   section — sec (sub-heading), note (highlighted note), rev (review box)
     *   table   — tbl (infrastructure grid), repeater — rep (add/remove rows)
     */
    public static function steps(): array
    {
        $yn = ['Yes', 'No'];

        return [
            ['n' => 'Institute', 'h' => 'Institute information.', 'f' => [
                ['k' => 'org_name', 'l' => 'Name of the Organization', 't' => 'text', 'r' => 1, 'w' => 1],
                ['k' => 'logo', 'l' => 'Institute Logo', 't' => 'file', 'r' => 1, 'w' => 1, 'img' => 1, 'acc' => '.jpg,.jpeg', 'h' => self::LOGO_SIZE_HINT],
                ['k' => 'address', 'l' => 'Postal Address', 't' => 'area', 'r' => 1, 'w' => 1],
                ['k' => 'landline', 'l' => 'Institute Landline No.', 't' => 'tel'],
                ['k' => 'mobile', 'l' => 'Institute Mobile No.', 't' => 'tel', 'r' => 1],
                ['k' => 'email', 'l' => 'Email Address', 't' => 'email', 'r' => 1, 'w' => 1],
                ['k' => 'state', 'l' => 'State of Institution', 't' => 'text', 'r' => 1],
                ['k' => 'year_est', 'l' => 'Year of Establishment', 't' => 'year', 'r' => 1],
            ]],
            ['n' => 'Center Head', 'h' => 'Information about the head of the institute / chief executive / principal / director.', 'f' => [
                ['k' => 'head_name', 'l' => 'Name of the Center Head', 't' => 'text', 'r' => 1, 'w' => 1],
                ['k' => 'head_desig', 'l' => 'Designation / Position Held at the Center', 't' => 'text', 'r' => 1, 'w' => 1],
                ['k' => 'head_address', 'l' => 'Postal Address of Center Head', 't' => 'area', 'r' => 1, 'w' => 1],
                ['k' => 'head_landline', 'l' => 'Landline No.', 't' => 'tel'],
                ['k' => 'head_mobile', 'l' => 'Mobile No.', 't' => 'tel', 'r' => 1],
                ['k' => 'head_email', 'l' => 'Email Address of the Center Head', 't' => 'email', 'r' => 1, 'w' => 1],
                ['k' => 'dob', 'l' => 'Date of Birth', 't' => 'date', 'r' => 1],
                ['k' => 'nationality', 'l' => 'Nationality', 't' => 'text', 'r' => 1],
                ['k' => 'sex', 'l' => 'Sex', 't' => 'radio', 'r' => 1, 'o' => ['Male', 'Female', 'Other']],
                ['k' => 'religion', 'l' => 'Religion (optional)', 't' => 'text'],
                ['k' => 'head_qual', 'l' => 'Educational Qualification', 't' => 'area', 'r' => 1, 'w' => 1],
                ['k' => 'head_photo', 'l' => 'Photograph of the Head of the Institute', 't' => 'file', 'r' => 1, 'w' => 1, 'img' => 1, 'acc' => '.jpg,.jpeg', 'h' => self::PHOTO_SIZE_HINT],
            ]],
            ['n' => 'Infrastructure', 'h' => 'Available infrastructure and facilities of the center.', 'f' => [
                ['sec' => 'Available Infrastructure Facility of the Center'],
                ['tbl' => 1],
                ['sec' => 'Details of Available Facilities of the Center'],
                ['k' => 'software', 'l' => 'Licensed Software', 't' => 'area', 'w' => 1],
                ['k' => 'instruments', 'l' => 'Practical Instrument', 't' => 'area', 'w' => 1],
                ['k' => 'n_comp', 'l' => 'No. of Computer', 't' => 'number'],
                ['k' => 'n_books', 'l' => 'No. of Reference Books', 't' => 'number'],
                ['k' => 'n_journal', 'l' => 'No. of Journal', 't' => 'number'],
                ['k' => 'n_cd', 'l' => "No. of CD's", 't' => 'number'],
                ['k' => 'n_proj', 'l' => 'No. of Projector / LED', 't' => 'number'],
                ['k' => 'internet', 'l' => 'Internet Facility', 't' => 'radio', 'o' => $yn],
                ['k' => 'speed', 'l' => 'Internet Speed', 't' => 'text', 's' => 'internet=Yes'],
                ['k' => 'power', 'l' => 'Inverter / Generator Facility', 't' => 'radio', 'o' => $yn],
                ['k' => 'water', 'l' => 'Drinking Water Facility', 't' => 'radio', 'o' => $yn],
            ]],
            ['n' => 'Staff & Governing Body', 'h' => 'Statements of teaching / non-teaching staff and governing body members.', 'f' => [
                ['sec' => 'Statement of Teaching Staff & Non-Teaching Staff'],
                ['rep' => 'st', 'l' => 'Staff Members', 'r' => 1, 'add' => '+ Add staff', 'h' => 'Add at least one. Use “Add staff” for more.', 'cols' => [
                    ['name', 'Name of staff', 'text'],
                    ['degree', 'Degree', 'text'],
                    ['subject', 'Subject', 'text'],
                    ['univ', 'University / Institution', 'text'],
                    ['desig', 'Designation', 'text'],
                    ['nature', 'Nature of appointment', ['Regular', 'Contractual']],
                    ['salary', 'Salary', 'text'],
                    ['doa', 'Date of appointment', 'date'],
                ]],
                ['sec' => 'Statement of Governing Body Members'],
                ['rep' => 'gb', 'l' => 'Governing Body Members', 'r' => 1, 'add' => '+ Add member', 'h' => 'Add at least one member.', 'cols' => [
                    ['name', 'Name', 'text'],
                    ['desig', 'Designation', 'text'],
                ]],
            ]],
            ['n' => 'Documents', 'h' => 'Documents enclosed and fee payment details.', 'f' => [
                ['sec' => 'List of Documents Enclosed'],
                ['k' => 'd_reg', 'l' => 'Registration Certificate of Trust / Society / Company / Any Others', 't' => 'file', 'r' => 1, 'w' => 1, 'acc' => self::DOC_ACCEPT, 'h' => self::DOC_SIZE_HINT],
                ['k' => 'd_pan', 'l' => 'PAN Card of the Institute / College (if available)', 't' => 'file', 'w' => 1, 'acc' => self::DOC_ACCEPT],
                ['k' => 'd_addr', 'l' => 'Address Proof of Institution', 't' => 'file', 'r' => 1, 'w' => 1, 'acc' => self::DOC_ACCEPT, 'h' => 'Lease Deed / Rent Agreement / Sale Deed / Ownership Documents'],
                ['k' => 'd_plan', 'l' => 'Floor Plan / Layout Map of the Institution', 't' => 'file', 'r' => 1, 'w' => 1, 'acc' => self::DOC_ACCEPT],
                ['k' => 'd_headid', 'l' => 'Photo ID & Address Proof of Head Management', 't' => 'file', 'r' => 1, 'w' => 1, 'acc' => self::DOC_ACCEPT],
                ['k' => 'd_photos', 'l' => 'Photographs of Theory Classroom, Practical Classroom, Laboratory, Conference Room, Library, Reception & Building Front View', 't' => 'file', 'r' => 1, 'w' => 1, 'multi' => 1, 'acc' => self::DOC_ACCEPT, 'h' => 'You can select several files'],
                ['k' => 'd_staff', 'l' => 'Self-attested qualification, Aadhaar photo copy and 3 passport size photos of all teaching, non-teaching staff and governing body members', 't' => 'file', 'r' => 1, 'w' => 1, 'multi' => 1, 'acc' => self::DOC_ACCEPT, 'h' => 'You can select several files (JPG/PDF)'],
                ['sec' => 'Affiliation Fee Payment (optional, if already paid)'],
                ['note' => ('Affiliation fee: Rs. 30,000/- payable in Cash / DD / Cheque / NEFT / Online Payment in favour of “' . org_name('Globe Allied Healthcare Skill Council') . '”, payable at Kolkata. Non-refundable.')],
                ['k' => 'pay_mode', 'l' => 'Payment Mode', 't' => 'select', 'o' => ['Cash', 'DD', 'Cheque', 'NEFT', 'Online Payment']],
                // Optional while nothing is chosen; once a mode is picked the
                // reference number and the date have to be filled in too
                // (r_if — enforced by the browser and by AffiliationController).
                ['k' => 'pay_ref', 'l' => 'Receipt / Draft / Cheque / Transaction No.', 't' => 'text', 'r_if' => 'pay_mode', 'r_msg' => 'Enter the receipt / draft / cheque / transaction no. — required once a payment mode is selected'],
                ['k' => 'pay_date', 'l' => 'Payment Date', 't' => 'date', 'r_if' => 'pay_mode', 'r_msg' => 'Enter the payment date — required once a payment mode is selected'],
            ]],
            ['n' => 'Declaration', 'h' => 'Review and declare.', 'f' => [
                ['rev' => 1],
                ['k' => 'dc1', 't' => 'consent', 'r' => 1, 'w' => 1, 'l' => 'I/We certify that all the information given above is complete, correct and true to my/our knowledge and belief. If found incorrect, it will automatically result in cancellation of nomination as associate.'],
                ['k' => 'dc2', 't' => 'consent', 'r' => 1, 'w' => 1, 'l' => "I/We confirm that our Organization / Society / Trust is free of any legal / official disputes whatsoever. I/We will have no right to challenge the Council's judgement in any court of law. All disputes are subject to Kolkata Jurisdiction only."],
                ['k' => 'dc3', 't' => 'consent', 'r' => 1, 'w' => 1, 'l' => 'I/We understand that Affiliation / Membership fees once paid will not be refunded in any circumstances or adjusted in any other way.'],
                ['k' => 'dc4', 't' => 'consent', 'r' => 1, 'w' => 1, 'l' => 'I/We declare that I/We am/are authorized to sign on behalf of my organization and that my directors and shareholders/members (where relevant) are in total agreement with my/our application.'],
                ['k' => 'dc5', 't' => 'consent', 'r' => 1, 'w' => 1, 'l' => 'If any information furnished is found wrong or incomplete, I/We declare that the Institute may be de-recognized and is open to any action as per law.'],
                ['k' => 'dc6', 't' => 'consent', 'r' => 1, 'w' => 1, 'l' => 'I/We understand that approval of my/our Institution Study/Learning Center shall be done as per the norms of the Council, and that all other norms will be followed as per the Council Guidelines.'],
                ['k' => 'dc7', 't' => 'consent', 'r' => 1, 'w' => 1, 'l' => 'I/We understand that affiliation is for lifetime, but renewal is compulsory every five years (renewal fee Rs. 10,000/-). If not renewed, the association will end and re-affiliation must be applied for in a new form.'],
                ['sec' => 'Date, Place & Signature'],
                ['k' => 'dec_date', 'l' => 'Date', 't' => 'date', 'r' => 1],
                ['k' => 'dec_place', 'l' => 'Place', 't' => 'text', 'r' => 1],
                ['k' => 'd_sign', 'l' => 'Signature of Head of Organization with Seal', 't' => 'file', 'r' => 1, 'w' => 1, 'acc' => self::DOC_ACCEPT, 'h' => 'Upload a clear image of the signed and sealed declaration. ' . self::DOC_SIZE_HINT],
            ]],
        ];
    }

    /**
     * Flat key => label map for everything the form can send, including the
     * infrastructure grid and the two repeaters. Used by the admin review view.
     */
    public static function fieldLabels(): array
    {
        $labels = [];

        foreach (self::steps() as $step) {
            foreach ($step['f'] as $field) {
                if (!empty($field['k'])) {
                    $labels[$field['k']] = $field['l'] ?? $field['k'];
                }
            }
        }

        foreach (self::infraRows() as $rowKey => $rowLabel) {
            foreach (self::infraCols() as $colKey => $colLabel) {
                $labels['inf_' . $rowKey . '_' . $colKey] = $rowLabel . ' — ' . $colLabel;
            }
        }

        $labels['st'] = 'Teaching / Non-Teaching Staff';
        $labels['gb'] = 'Governing Body Members';

        return $labels;
    }

    /** Single-file fields: key => true (all other file fields take several files). */
    public static function multiFileKeys(): array
    {
        return ['d_photos', 'd_staff'];
    }

    /** Application number handed to the applicant, e.g. GAHSC-AFF-2026-482913. */
    public static function makeReference(): string
    {
        $year = now()->format('Y');

        do {
            $reference = ('' . org_short('GAHSC') . '-AFF-') . $year . '-' . str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    /** Human label for the stored status key. */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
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

    /**
     * Approve the application: create the institute in `add_institute` (so it
     * appears in View Institute) and link it back to this application.
     *
     * Validity is the affiliation renewal cycle — five years from the approval
     * date — and the login is a generated centre code plus a generated
     * password. The password is shown to the admin once, on the approval
     * response, and is never stored in clear; if it is lost the admin sets a new
     * one from the institute's own edit form.
     *
     * @throws \RuntimeException when the institute cannot be created.
     */
    public function approve(?string $note = null): AddInstitute
    {
        if ($this->institute_id && ($institute = AddInstitute::find($this->institute_id))) {
            $this->markApproved($institute, $note);

            return $institute;
        }

        $email = trim((string) $this->email);
        if ($email !== '' && AddInstitute::where('institute_email', $email)->exists()) {
            throw new \RuntimeException('An institute with this email already exists — link or edit it instead of approving again.');
        }

        $password = 'Gahsc' . random_int(100000, 999999);

        $institute = AddInstitute::create([
            'institute_name' => $this->org_name ?: ($this->head_name ?: 'Affiliated Institute'),
            'institute_email' => $email !== '' ? $email : null,
            'institute_date' => now()->toDateString(),
            'institute_end_date' => now()->addYears(5)->subDay()->toDateString(),
            'institute_years' => 5,
            'password' => Hash::make($password),
            // Not the password itself: see AddInstitute::$plainPassword.
            'password_show' => '',
            'institute_code' => AddInstitute::nextInstituteCode(),
            'institute_phone' => $this->phone ?: $this->value('head_mobile'),
            'institute_address' => $this->value('address'),
            'institute_status' => 'active',
            // The head of the institute is the applicant's centre head, with
            // their photo from the form.
            'head_name' => $this->head_name,
            'head_position' => $this->value('head_desig'),
            'head_pic' => $this->filesFor('head_photo')[0] ?? null,
            // The logo uploaded with the application becomes the institute's
            // logo, which View Institute and the institute panel already show.
            'institute_logo' => $this->filesFor('logo')[0] ?? null,
        ]);

        $institute->plainPassword = $password;

        $this->markApproved($institute, $note);

        return $institute;
    }

    private function markApproved(AddInstitute $institute, ?string $note): void
    {
        $this->status = 'approved';
        $this->institute_id = $institute->id;
        $this->review_note = $note ?: $this->review_note;
        $this->approved_at = now();
        $this->rejected_at = null;
        $this->is_read = true;
        $this->save();
    }

    /** Reject: keep the application number and any documents for the record. */
    public function reject(?string $note = null): void
    {
        $this->status = 'rejected';
        $this->review_note = $note ?: $this->review_note;
        $this->rejected_at = now();
        $this->approved_at = null;
        $this->is_read = true;
        $this->save();
    }

    /** Payload the admin review view renders, plus the institute created on approval. */
    public function reviewPayload(): array
    {
        return [
            'reference' => $this->reference,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'institute_name' => $this->org_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'state' => $this->state,
            'head_name' => $this->head_name,
            'submitted_at' => $this->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            'decided_at' => ($this->approved_at ?? $this->rejected_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            'review_note' => $this->review_note,
            'institute_id' => $this->institute_id,
            'payload' => $this->payload ?? [],
            'files' => $this->allFiles(),
        ];
    }
}
