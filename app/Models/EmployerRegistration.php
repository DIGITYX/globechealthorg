<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployerRegistration extends Model
{
    protected $table = 'employer_registrations';

    /** Canonical organisation types — must match the public form. */
    public const ORG_TYPES = [
        'Hospital',
        'Nursing Home',
        'Clinic / Healthcare Centre',
        'Healthcare Service Provider',
        'Pathology Laboratory',
        'Diagnostic / Imaging Centre',
        'Physiotherapy / Rehabilitation Centre',
        'Allied Healthcare Facility',
        'Wellness & Support Organisation',
        'Company',
        'Educational Institution',
        'Training Organisation',
        'Healthcare Technology Organisation',
        'Professional Service Organisation',
        'Skill-Development Organisation',
        'Other',
    ];

    /** Canonical collaboration areas — must match the public form. */
    public const COLLAB_AREAS = [
        'Recruitment',
        'Internship',
        'Industry Visit',
        'Expert Session',
        'Workshop',
        'Career Programme',
        'Skill Development',
        'Other Collaboration',
    ];

    /** Pending → Approved / Rejected. Nothing else is ever shown to the employer. */
    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'reference',
        'employer_id',
        'org_name',
        'org_type',
        'sector',
        'intl',
        'address',
        'city',
        'state',
        'country',
        'pin',
        'website',
        'org_doc_path',
        'org_doc_name',
        'contact_name',
        'designation',
        'email',
        'phone',
        'alt_phone',
        'alt_email',
        'collab',
        'collab_other',
        'jobs',
        'job_note',
        'int_area',
        'int_dur',
        'int_elig',
        'int_num',
        'int_loc',
        'int_sup',
        'skills_req',
        'remarks',
        'consents',
        'status',
        'is_read',
        'admin_note',
        'review_note',
        'approved_at',
        'rejected_at',
    ];

    protected $casts = [
        'collab' => 'array',
        'jobs' => 'array',
        'consents' => 'array',
        'intl' => 'string',
        'is_read' => 'boolean',
        'int_num' => 'integer',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    /** Human label for the stored status key. */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    /** Application number the employer receives on submit, e.g. GAHSC-EMP-2026-482913. */
    public static function makeReference(): string
    {
        $year = now()->format('Y');

        do {
            $reference = ('' . org_short('GAHSC') . '-EMP-') . $year . '-' . str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * Employer ID number, minted only when a registration is approved,
     * e.g. GAHSC-ER-2026-000123. Sequential per year so the numbers read
     * as the council's own register rather than random codes.
     */
    public static function makeEmployerId(): string
    {
        $year = now()->format('Y');
        $prefix = ('' . org_short('GAHSC') . '-ER-') . $year . '-';

        $last = static::where('employer_id', 'like', $prefix . '%')
            ->orderByDesc('employer_id')
            ->value('employer_id');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        do {
            $employerId = $prefix . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('employer_id', $employerId)->exists());

        return $employerId;
    }

    /** Approve: mint the employer ID once and stamp the decision time. */
    public function approve(?string $note = null): void
    {
        if (!$this->employer_id) {
            $this->employer_id = static::makeEmployerId();
        }

        $this->status = 'approved';
        $this->review_note = $note ?: $this->review_note;
        $this->approved_at = now();
        $this->rejected_at = null;
        $this->is_read = true;
        $this->save();
    }

    /** Reject: keep the application number, drop any employer ID. */
    public function reject(?string $note = null): void
    {
        $this->status = 'rejected';
        $this->review_note = $note ?: $this->review_note;
        $this->rejected_at = now();
        $this->approved_at = null;
        $this->employer_id = null;
        $this->is_read = true;
        $this->save();
    }

    /** Public status payload for the application-number lookup. */
    public function statusPayload(): array
    {
        $decided = $this->approved_at ?? $this->rejected_at;

        return [
            'reference' => $this->reference,
            'organisation' => $this->org_name,
            'contact' => $this->contact_name,
            'submitted_at' => $this->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'employer_id' => $this->employer_id,
            'review_note' => $this->review_note,
            'decided_at' => $decided ? $decided->timezone('Asia/Kolkata')->format('d M Y, h:i A') : null,
        ];
    }
}
