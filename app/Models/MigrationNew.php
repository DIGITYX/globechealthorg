<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Migration Card request for a NEW STUDENT.
 * Flow: institute request → admin approve (eligibility + wallet) → approved.
 */
class MigrationNew extends Model
{
    protected $table = 'migration_new';

    protected $fillable = [
        'institute_id',
        'institute_name',
        'enrollment_no',
        'student_name',
        'course',
        'department',
        'status',
        'mode',
        'amount',
        'wallet_txn_id',
        'migration_no',
        'issue_date',
        'serial_no',
        'barcode',
        'rejection_reason',
        'requested_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'amount'       => 'decimal:2',
            'issue_date'   => 'date',
            'requested_at' => 'datetime',
            'approved_at'  => 'datetime',
        ];
    }

    public const STATUS_REQUEST = 'request';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public static function resolveFee(bool $duplicate = false): float
    {
        return DocumentFeeNew::resolveMigrationFee($duplicate);
    }

    /** An approved Migration Card already exists for this enrollment. */
    public static function hasApprovedMigration(string $enrollmentNo): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('status', self::STATUS_APPROVED)
            ->exists();
    }

    /** A request/approved Migration Card is already in progress for this enrollment. */
    public static function hasActiveRequest(string $enrollmentNo): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->whereIn('status', [self::STATUS_REQUEST, self::STATUS_APPROVED])
            ->exists();
    }
}
