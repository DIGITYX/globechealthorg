<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Generic NEW STUDENT certificate document (Provisional / Character /
 * Bonafide / Transfer / Course Completion / Attendance). Exact mirror of the
 * 22-26 Cert226 flow: institute request → admin approve (eligibility +
 * wallet) → approved.
 *
 * One class serves all six tables — instantiate with ::for('provisional') etc.
 */
class CertNew extends Model
{
    /** Doc key → [table, fee prefix, label, wallet purpose, doc-no prefix]. */
    public const DOCS = [
        'provisional' => [
            'table' => 'provisional_certificate_new',
            'fee' => 'provisional',
            'label' => 'Provisional Certificate',
            'purpose' => 'student_new_provisional',
            'prefix' => 'RAHSC/NPROV/',
        ],
        'character' => [
            'table' => 'character_certificate_new',
            'fee' => 'character',
            'label' => 'Character Certificate',
            'purpose' => 'student_new_character',
            'prefix' => 'RAHSC/NCHAR/',
        ],
        'bonafide' => [
            'table' => 'bonafide_certificate_new',
            'fee' => 'bonafide',
            'label' => 'Bonafide Certificate',
            'purpose' => 'student_new_bonafide',
            'prefix' => 'RAHSC/NBON/',
        ],
        'transfer' => [
            'table' => 'transfer_certificate_new',
            'fee' => 'transfer',
            'label' => 'Transfer Certificate',
            'purpose' => 'student_new_transfer',
            'prefix' => 'RAHSC/NTC/',
        ],
        'course_completion' => [
            'table' => 'course_completion_new',
            'fee' => 'course_completion',
            'label' => 'Course Completion Certificate',
            'purpose' => 'student_new_course_completion',
            'prefix' => 'RAHSC/NCC/',
        ],
        'attendance' => [
            'table' => 'attendance_certificate_new',
            'fee' => 'attendance',
            'label' => 'Attendance Certificate',
            'purpose' => 'student_new_attendance',
            'prefix' => 'RAHSC/NATT/',
        ],
    ];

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
        'certificate_no',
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
            'amount' => 'decimal:2',
            'issue_date' => 'date',
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public const STATUS_REQUEST = 'request';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    /** Instance bound to one document type. */
    public static function for(string $docKey): self
    {
        $inst = new static();
        $inst->setDocKey($docKey);
        return $inst;
    }

    /** Bind this instance (and its new queries) to a document table. */
    public function setDocKey(string $docKey): void
    {
        if (!isset(self::DOCS[$docKey])) {
            throw new \InvalidArgumentException("Unknown new-student certificate document: {$docKey}");
        }
        $this->table = self::DOCS[$docKey]['table'];
    }

    /** Config for a doc key. */
    public static function cfg(string $docKey): array
    {
        if (!isset(self::DOCS[$docKey])) {
            throw new \InvalidArgumentException("Unknown new-student certificate document: {$docKey}");
        }
        return self::DOCS[$docKey];
    }

    /** Normal fee (new issue) for this document type. */
    public static function resolveFee(string $docKey, bool $duplicate = false, string $mode = 'normal'): float
    {
        $cfg = self::cfg($docKey);
        $row = DocumentFeeNew::globalRow();
        $suffix = $duplicate ? 'duplicate_fee' : 'new_fee';
        $col = $cfg['fee'] . '_' . $suffix . ($mode === 'express' ? '_express' : '');

        return (float) ($row->$col ?? 0);
    }

    /** An approved document of this type already exists for the enrollment. */
    public static function hasApproved(string $docKey, string $enrollmentNo): bool
    {
        return self::for($docKey)->newQuery()
            ->where('enrollment_no', $enrollmentNo)
            ->where('status', self::STATUS_APPROVED)
            ->exists();
    }

    /** A request/approved document of this type is already in progress. */
    public static function hasActiveRequest(string $docKey, string $enrollmentNo): bool
    {
        return self::for($docKey)->newQuery()
            ->where('enrollment_no', $enrollmentNo)
            ->whereIn('status', [self::STATUS_REQUEST, self::STATUS_APPROVED])
            ->exists();
    }
}
