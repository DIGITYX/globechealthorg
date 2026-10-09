<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Enrollment verification request submitted from the Student Support >
 * Enrollment Verification form. Mirrors the Pledge flow: the applicant pays
 * (unless the relationship is government), the row lands in the admin panel
 * as pending and the admin approves / rejects it.
 */
class EnrollmentVerification extends Model
{
    /** Relationship values — only government employers are free. */
    public const RELATIONSHIP_SELF = 'self';
    public const RELATIONSHIP_PARENT = 'father_mother';
    public const RELATIONSHIP_PRIVATE_EMPLOYER = 'private_employer';
    public const RELATIONSHIP_GOVERNMENT_EMPLOYER = 'government_employer';

    /** Verification required for. */
    public const FOR_EDUCATION = 'education';
    public const FOR_JOB = 'job';

    protected $fillable = [
        'ref_no',
        'applicant_name',
        'relationship',
        'email',
        'verification_for',
        'verification_document',
        'mobile_no',
        'candidate_name',
        'enrollment_no',
        'marksheet_degree_no',
        'id_proof',
        'address',
        'send_via_mail',
        'send_via_post',
        'fee_amount',
        'payment_mode',
        'payment_transaction_id',
        'payment_document',
        'payment_status',
        'status',
        'rejected_reason',
        'approved_at',
    ];

    protected $casts = [
        'send_via_mail' => 'boolean',
        'send_via_post' => 'boolean',
        'fee_amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    /** Government applicants are never charged. */
    public static function isFreeRelationship(?string $relationship): bool
    {
        return $relationship === self::RELATIONSHIP_GOVERNMENT_EMPLOYER;
    }
}
