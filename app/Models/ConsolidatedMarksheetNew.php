<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Consolidated Marksheet request for a NEW STUDENT.
 * Flow: institute request → admin approve (eligibility + wallet) → approved.
 * One consolidated sheet combining every approved year's marks; the marks
 * snapshot is frozen at approval.
 */
class ConsolidatedMarksheetNew extends Model
{
    protected $table = 'consolidated_marksheet_new';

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
        'consolidated_no',
        'year_data_json',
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
            'amount'         => 'decimal:2',
            'year_data_json' => 'array',
            'issue_date'     => 'date',
            'requested_at'   => 'datetime',
            'approved_at'    => 'datetime',
        ];
    }

    public const STATUS_REQUEST = 'request';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public static function resolveFee(bool $duplicate = false): float
    {
        return DocumentFeeNew::resolveConsolidatedFee($duplicate);
    }

    /** An approved Consolidated Marksheet already exists for this enrollment. */
    public static function hasApprovedConsolidated(string $enrollmentNo): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->where('status', self::STATUS_APPROVED)
            ->exists();
    }

    /** A request/approved Consolidated Marksheet is already in progress. */
    public static function hasActiveRequest(string $enrollmentNo): bool
    {
        return self::where('enrollment_no', $enrollmentNo)
            ->whereIn('status', [self::STATUS_REQUEST, self::STATUS_APPROVED])
            ->exists();
    }
}
