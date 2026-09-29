<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Generic 22-26 certificate document (Provisional / Character / Bonafide /
 * Transfer / Course Completion / Attendance). Same LOR-style flow: institute
 * request → admin approve (eligibility + wallet) → approved.
 *
 * One class serves all six tables — instantiate with ::for('provisional') etc.
 */
class Cert226 extends Model
{
    /** Doc key → [table, fee prefix, label, wallet purpose, doc-no prefix]. */
    public const DOCS = [
        'provisional' => [
            'table' => 'provisional_certificate_22_26',
            'fee' => 'provisional',
            'label' => 'Provisional Certificate',
            'purpose' => 'student_226_provisional',
            'prefix' => 'RAHSC/PROV/',
        ],
        'character' => [
            'table' => 'character_certificate_22_26',
            'fee' => 'character',
            'label' => 'Character Certificate',
            'purpose' => 'student_226_character',
            'prefix' => 'RAHSC/CHAR/',
        ],
        'bonafide' => [
            'table' => 'bonafide_certificate_22_26',
            'fee' => 'bonafide',
            'label' => 'Bonafide Certificate',
            'purpose' => 'student_226_bonafide',
            'prefix' => 'RAHSC/BON/',
        ],
        'transfer' => [
            'table' => 'transfer_certificate_22_26',
            'fee' => 'transfer',
            'label' => 'Transfer Certificate',
            'purpose' => 'student_226_transfer',
            'prefix' => 'RAHSC/TC/',
        ],
        'course_completion' => [
            'table' => 'course_completion_22_26',
            'fee' => 'course_completion',
            'label' => 'Course Completion Certificate',
            'purpose' => 'student_226_course_completion',
            'prefix' => 'RAHSC/CC/',
        ],
        'attendance' => [
            'table' => 'attendance_certificate_22_26',
            'fee' => 'attendance',
            'label' => 'Attendance Certificate',
            'purpose' => 'student_226_attendance',
            'prefix' => 'RAHSC/ATT/',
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
            throw new \InvalidArgumentException("Unknown 22-26 certificate document: {$docKey}");
        }
        $this->table = self::DOCS[$docKey]['table'];
    }

    /** Config for a doc key. */
    public static function cfg(string $docKey): array
    {
        if (!isset(self::DOCS[$docKey])) {
            throw new \InvalidArgumentException("Unknown 22-26 certificate document: {$docKey}");
        }
        return self::DOCS[$docKey];
    }

    /** Normal fee (new issue) for this document type. */
    public static function resolveFee(string $docKey, bool $duplicate = false, string $mode = 'normal'): float
    {
        $cfg = self::cfg($docKey);
        $row = DocumentFee226::globalRow();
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
