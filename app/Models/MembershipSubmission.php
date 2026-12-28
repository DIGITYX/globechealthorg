<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A submission from one of the public membership forms:
 *  - membership : Become a Member application
 *  - engagement : Member Engagement interest form
 *
 * Both forms post different fields, so the submitted values live in the
 * payload JSON and uploads in files JSON; only the fields the admin list
 * needs are lifted into their own columns.
 */
class MembershipSubmission extends Model
{
    protected $table = 'membership_submissions';

    public const TYPE_MEMBERSHIP = 'membership';
    public const TYPE_ENGAGEMENT = 'engagement';
    public const TYPE_NOMINATION = 'award-nomination';
    public const TYPE_HONORARY = 'honorary-award';
    public const TYPE_COMMUNITY = 'community-engagement';
    public const TYPE_CONSULTANT = 'consultant';
    public const TYPE_VOLUNTEER = 'volunteer';

    public const TYPES = [
        self::TYPE_MEMBERSHIP => 'Membership Application',
        self::TYPE_ENGAGEMENT => 'Engagement Interest',
        self::TYPE_NOMINATION => 'Award Nomination',
        self::TYPE_HONORARY => 'Honorary Award Application',
        self::TYPE_COMMUNITY => 'Community Engagement Interest',
        self::TYPE_CONSULTANT => 'Consultant Application',
        self::TYPE_VOLUNTEER => 'Volunteer Application',
    ];

    /** Pending → Approved / Rejected, the same flow as employer registrations. */
    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    /** Canonical membership categories — must match the public forms. */
    public const CATEGORIES = [
        'Student Member',
        'Individual Member',
        'Associate Member',
        'Professional Member',
        'Faculty / Educator Member',
        'Consultant Member',
        'Institutional Member',
        'Corporate / Industry Member',
    ];

    protected $fillable = [
        'type',
        'reference',
        'membership_no',
        'name',
        'email',
        'mobile',
        'category',
        'city',
        'state',
        'status',
        'is_read',
        'admin_note',
        'review_note',
        'payload',
        'files',
        'approved_at',
        'rejected_at',
        'payment_required',
        'payment_amount',
        'payment_mode',
        'payment_reference',
        'payment_bank',
        'payment_date',
        'payment_screenshot',
        'payment_verified_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'files' => 'array',
        'is_read' => 'boolean',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'payment_required' => 'boolean',
        'payment_amount' => 'decimal:2',
        'payment_date' => 'date',
        'payment_verified_at' => 'datetime',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst((string) $this->type);
    }

    /** Application number shown on submit, e.g. GAHSC-MEM-2026-482913. */
    public static function makeReference(string $type): string
    {
        $prefixes = [
            self::TYPE_MEMBERSHIP => ('' . org_short('GAHSC') . '-MEM-'),
            self::TYPE_ENGAGEMENT => ('' . org_short('GAHSC') . '-ENG-'),
            self::TYPE_NOMINATION => ('' . org_short('GAHSC') . '-AN-'),
            self::TYPE_HONORARY => ('' . org_short('GAHSC') . '-HON-'),
            self::TYPE_COMMUNITY => ('' . org_short('GAHSC') . '-SCE-'),
            self::TYPE_CONSULTANT => ('' . org_short('GAHSC') . '-CON-'),
            self::TYPE_VOLUNTEER => ('' . org_short('GAHSC') . '-VOL-'),
        ];
        $prefix = $prefixes[$type] ?? ('' . org_short('GAHSC') . '-MEM-');
        $year = now()->format('Y');

        do {
            $reference = $prefix . $year . '-' . str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * Membership number minted only when a membership application is
     * approved, e.g. GAHSC-M-2026-000123. Sequential per year.
     */
    public static function makeMembershipNo(): string
    {
        $year = now()->format('Y');
        $prefix = ('' . org_short('GAHSC') . '-M-') . $year . '-';

        $last = static::where('membership_no', 'like', $prefix . '%')
            ->orderByDesc('membership_no')
            ->value('membership_no');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        do {
            $number = $prefix . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('membership_no', $number)->exists());

        return $number;
    }

    /** Approve: mint the membership number once and stamp the decision time. */
    public function approve(?string $note = null): void
    {
        if ($this->type === self::TYPE_MEMBERSHIP && !$this->membership_no) {
            $this->membership_no = static::makeMembershipNo();
        }

        $this->status = 'approved';
        $this->review_note = $note ?: $this->review_note;
        $this->approved_at = now();
        $this->rejected_at = null;
        $this->is_read = true;
        $this->save();
    }

    /** Reject: keep the application number, drop any membership number. */
    public function reject(?string $note = null): void
    {
        $this->status = 'rejected';
        $this->review_note = $note ?: $this->review_note;
        $this->rejected_at = now();
        $this->approved_at = null;
        $this->membership_no = null;
        $this->is_read = true;
        $this->save();
    }

    /** Public status payload (application number lookup). */
    public function statusPayload(): array
    {
        $decided = $this->approved_at ?? $this->rejected_at;

        return [
            'reference' => $this->reference,
            'type' => $this->type,
            'type_label' => $this->typeLabel(),
            'name' => $this->name,
            'category' => $this->category,
            'submitted_at' => $this->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'membership_no' => $this->membership_no,
            'review_note' => $this->review_note,
            'decided_at' => $decided ? $decided->timezone('Asia/Kolkata')->format('d M Y, h:i A') : null,
            'payment_required' => (bool) $this->payment_required,
            'payment_amount' => $this->payment_required ? (float) $this->payment_amount : null,
            'payment_recorded' => (bool) $this->payment_screenshot,
            'payment_verified' => (bool) $this->payment_verified_at,
        ];
    }
}
