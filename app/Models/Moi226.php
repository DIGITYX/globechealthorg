<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * MOI (Medium of Instruction) request for a STUDENT 22-26.
 * Flow: institute request → admin approve (eligibility + wallet) → approved.
 */
class Moi226 extends Model
{
    protected $table = 'moi_22_26';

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
        'moi_no',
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
            'amount'      => 'decimal:2',
            'issue_date'  => 'date',
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public const STATUS_REQUEST = 'request';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    /** The single global 22-26 fee row lives on DocumentFee226. */
    public static function resolveFee(bool $duplicate = false): float
    {
        return \App\Models\DocumentFee226::resolveMoiFee($duplicate);
    }

    /** An approved MOI already exists for this enrollment. */
    public static function hasApprovedMoi(string $enrollmentNo): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('status', self::STATUS_APPROVED)
            ->exists();
    }

    /** A request/approved MOI is already in progress for this enrollment. */
    public static function hasActiveRequest(string $enrollmentNo): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->whereIn('status', [self::STATUS_REQUEST, self::STATUS_APPROVED])
            ->exists();
    }
}
