<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Enrollment verification request submitted from the Student Support >
 * Enrollment Verification form. Mirrors the Pledge flow: the applicant pays
 * (unless the relationship is government), the row lands in the admin panel
 * as pending and the admin approves / rejects it.
 *
 * Two numbers are involved:
 *  - application_no — issued immediately on form submit, used to check status;
 *  - ref_no          — issued only when the admin approves the request.
 */
class EnrollmentVerification extends Model
{
    /** Relationship values — only government employers are free. */
    public const RELATIONSHIP_SELF = 'self';
    public const RELATIONSHIP_PARENT = 'father_mother';
    public const RELATIONSHIP_PRIVATE_EMPLOYER = 'private_employer';
    public const RELATIONSHIP_GOVERNMENT_EMPLOYER = 'government_employer';
    public const RELATIONSHIP_OTHER = 'other';

    /** Every relationship the applicant can choose (value => label). */
    public const RELATIONSHIPS = [
        self::RELATIONSHIP_SELF => 'Self',
        self::RELATIONSHIP_PARENT => 'Father / Mother',
        self::RELATIONSHIP_PRIVATE_EMPLOYER => 'Private Employer',
        self::RELATIONSHIP_GOVERNMENT_EMPLOYER => 'Government Employer',
        self::RELATIONSHIP_OTHER => 'Other',
    ];

    /** Verification required for. */
    public const FOR_EDUCATION = 'education';
    public const FOR_JOB = 'job';

    /** Relationships that must pay the verification fee. */
    public const PAYING_RELATIONSHIPS = [
        self::RELATIONSHIP_SELF,
        self::RELATIONSHIP_PARENT,
        self::RELATIONSHIP_PRIVATE_EMPLOYER,
        self::RELATIONSHIP_OTHER,
    ];

    /** Relationships that require the employer organisation + designation. */
    public const EMPLOYER_RELATIONSHIPS = [
        self::RELATIONSHIP_PRIVATE_EMPLOYER,
        self::RELATIONSHIP_GOVERNMENT_EMPLOYER,
    ];

    protected $fillable = [
        'application_no',
        'ref_no',
        'applicant_name',
        'relationship',
        'organisation_name',
        'designation',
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

    /** Private / government employers must fill in organisation + designation. */
    public static function needsEmployerDetails(?string $relationship): bool
    {
        return in_array($relationship, self::EMPLOYER_RELATIONSHIPS, true);
    }
}
