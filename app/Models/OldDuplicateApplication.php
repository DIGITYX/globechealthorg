<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OldDuplicateApplication extends Model
{
    protected $table = 'old_duplicate_applications';

    public const STATUS_REQUEST = 'request';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'institute_id',
        'institute_name',
        'enrollment_no',
        'student_name',
        'course',
        'department',
        'status',
        'total_amount',
        'wallet_txn_id',
        'rejection_reason',
        'requested_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function documents()
    {
        return $this->hasMany(OldDuplicateDocument::class, 'application_id');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }

    /**
     * True when this student has an in-flight (not yet approved/rejected) request.
     */
    public static function hasActiveApplication(string $enrollmentNo): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('status', self::STATUS_REQUEST)
            ->exists();
    }

    /**
     * True when an APPROVED duplicate already exists for a given doc type of a
     * student (duplicates are issued once per original document).
     */
    public static function hasApprovedDuplicate(string $enrollmentNo, string $docType): bool
    {
        return self::where('old_duplicate_applications.enrollment_no', $enrollmentNo)
            ->where('old_duplicate_applications.status', self::STATUS_APPROVED)
            ->where('old_duplicate_documents.doc_type', $docType)
            ->join('old_duplicate_documents', 'old_duplicate_documents.application_id', '=', 'old_duplicate_applications.id')
            ->exists();
    }

    /**
     * Ids of the approved duplicate documents of one type for an enrollment.
     */
    public static function duplicateDocIds(string $enrollmentNo, string $docType): array
    {
        return self::where('old_duplicate_applications.enrollment_no', $enrollmentNo)
            ->where('old_duplicate_applications.status', self::STATUS_APPROVED)
            ->where('old_duplicate_documents.doc_type', $docType)
            ->join('old_duplicate_documents', 'old_duplicate_documents.application_id', '=', 'old_duplicate_applications.id')
            ->pluck('old_duplicate_documents.id')
            ->all();
    }
}
