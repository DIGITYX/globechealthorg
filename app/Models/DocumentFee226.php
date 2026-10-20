<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Document fees for the STUDENT 22-26 section — ONE global row, separate from
 * the old-student document_fees table. Covers the transcript plus the 22-26
 * documents: LOR (Letter of Recommendation), MOI (Medium of Instruction),
 * Consolidated Marksheet and Migration Card. Each document has a NEW fee
 * (first issue) and a DUPLICATE fee (re-issue).
 */
class DocumentFee226 extends Model
{
    protected $table = 'document_fees_22_26';

    protected $fillable = [
        'transcript_new_fee',
        'transcript_new_fee_express',
        'transcript_duplicate_fee',
        'transcript_duplicate_fee_express',
        'marksheet_duplicate_fee',
        'marksheet_duplicate_fee_express',
        'certificate_duplicate_fee',
        'certificate_duplicate_fee_express',
        'lor_new_fee',
        'lor_new_fee_express',
        'lor_duplicate_fee',
        'lor_duplicate_fee_express',
        'moi_new_fee',
        'moi_new_fee_express',
        'moi_duplicate_fee',
        'moi_duplicate_fee_express',
        'consolidated_new_fee',
        'consolidated_new_fee_express',
        'consolidated_duplicate_fee',
        'consolidated_duplicate_fee_express',
        'migration_new_fee',
        'migration_new_fee_express',
        'migration_duplicate_fee',
        'migration_duplicate_fee_express',
        // Six certificate documents (provisional/character/bonafide/transfer/
        // course-completion/attendance) — normal + express fee pair each.
        'provisional_new_fee',
        'provisional_new_fee_express',
        'provisional_duplicate_fee',
        'provisional_duplicate_fee_express',
        'character_new_fee',
        'character_new_fee_express',
        'character_duplicate_fee',
        'character_duplicate_fee_express',
        'bonafide_new_fee',
        'bonafide_new_fee_express',
        'bonafide_duplicate_fee',
        'bonafide_duplicate_fee_express',
        'transfer_new_fee',
        'transfer_new_fee_express',
        'transfer_duplicate_fee',
        'transfer_duplicate_fee_express',
        'course_completion_new_fee',
        'course_completion_new_fee_express',
        'course_completion_duplicate_fee',
        'course_completion_duplicate_fee_express',
        'attendance_new_fee',
        'attendance_new_fee_express',
        'attendance_duplicate_fee',
        'attendance_duplicate_fee_express',
        // Subject-wise attendance RECORD (distinct from the attendance certificate above).
        'attendance_record_new_fee',
        'attendance_record_new_fee_express',
        'attendance_record_duplicate_fee',
        'attendance_record_duplicate_fee_express',
    ];

    protected function casts(): array
    {
        return [
            'transcript_new_fee'         => 'decimal:2',
            'transcript_new_fee_express' => 'decimal:2',
            'transcript_duplicate_fee'   => 'decimal:2',
            'transcript_duplicate_fee_express' => 'decimal:2',
            'marksheet_duplicate_fee'    => 'decimal:2',
            'marksheet_duplicate_fee_express'  => 'decimal:2',
            'certificate_duplicate_fee'  => 'decimal:2',
            'certificate_duplicate_fee_express' => 'decimal:2',
            'lor_new_fee'                => 'decimal:2',
            'lor_new_fee_express'        => 'decimal:2',
            'lor_duplicate_fee'          => 'decimal:2',
            'lor_duplicate_fee_express'  => 'decimal:2',
            'moi_new_fee'                => 'decimal:2',
            'moi_new_fee_express'        => 'decimal:2',
            'moi_duplicate_fee'          => 'decimal:2',
            'moi_duplicate_fee_express'  => 'decimal:2',
            'consolidated_new_fee'       => 'decimal:2',
            'consolidated_new_fee_express' => 'decimal:2',
            'consolidated_duplicate_fee' => 'decimal:2',
            'consolidated_duplicate_fee_express' => 'decimal:2',
            'migration_new_fee'          => 'decimal:2',
            'migration_new_fee_express'  => 'decimal:2',
            'migration_duplicate_fee'    => 'decimal:2',
            'migration_duplicate_fee_express' => 'decimal:2',
            'provisional_new_fee'         => 'decimal:2',
            'provisional_new_fee_express' => 'decimal:2',
            'provisional_duplicate_fee'   => 'decimal:2',
            'provisional_duplicate_fee_express' => 'decimal:2',
            'character_new_fee'           => 'decimal:2',
            'character_new_fee_express'   => 'decimal:2',
            'character_duplicate_fee'     => 'decimal:2',
            'character_duplicate_fee_express' => 'decimal:2',
            'bonafide_new_fee'            => 'decimal:2',
            'bonafide_new_fee_express'    => 'decimal:2',
            'bonafide_duplicate_fee'      => 'decimal:2',
            'bonafide_duplicate_fee_express' => 'decimal:2',
            'transfer_new_fee'            => 'decimal:2',
            'transfer_new_fee_express'    => 'decimal:2',
            'transfer_duplicate_fee'      => 'decimal:2',
            'transfer_duplicate_fee_express' => 'decimal:2',
            'course_completion_new_fee'   => 'decimal:2',
            'course_completion_new_fee_express' => 'decimal:2',
            'course_completion_duplicate_fee' => 'decimal:2',
            'course_completion_duplicate_fee_express' => 'decimal:2',
            'attendance_new_fee'          => 'decimal:2',
            'attendance_new_fee_express'  => 'decimal:2',
            'attendance_duplicate_fee'    => 'decimal:2',
            'attendance_duplicate_fee_express' => 'decimal:2',
            'attendance_record_new_fee' => 'decimal:2',
            'attendance_record_new_fee_express' => 'decimal:2',
            'attendance_record_duplicate_fee' => 'decimal:2',
            'attendance_record_duplicate_fee_express' => 'decimal:2',
        ];
    }

    /** Processing modes: NORMAL is the default; EXPRESS costs the *_express_fee. */
    public const MODES = ['normal', 'express'];

    /** Sanitize a requested mode — anything else falls back to normal. */
    public static function sanitizeMode(?string $mode): string
    {
        return in_array(strtolower((string) $mode), self::MODES, true) ? strtolower($mode) : 'normal';
    }

    /** True when the express fee is configured (> 0) for the given fee column. */
    public static function expressConfigured(string $feeColumn): bool
    {
        $row = self::globalRow();
        $col = $feeColumn . '_express';

        return isset($row->$col) && (float) $row->$col > 0;
    }

    /** The single global 22-26 fee row (auto-created on first use). */
    public static function globalRow(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    /**
     * Transcript fee for a 22-26 student — new (first issue) or duplicate, in
     * the requested processing mode (normal | express).
     */
    public static function resolveTranscriptFee(bool $duplicate = false, string $mode = 'normal'): float
    {
        $row = self::globalRow();

        return (float) ($duplicate
            ? ($mode === 'express' ? $row->transcript_duplicate_fee_express : $row->transcript_duplicate_fee)
            : ($mode === 'express' ? $row->transcript_new_fee_express : $row->transcript_new_fee));
    }

    /**
     * Subject-wise attendance RECORD fee (first issue only — re-issues go
     * through the duplicate-document flow). Separate from the attendance
     * certificate's `attendance_*` fees.
     */
    public static function resolveAttendanceRecordFee(bool $duplicate = false, string $mode = 'normal'): float
    {
        $row = self::globalRow();

        return (float) ($duplicate
            ? ($mode === 'express' ? $row->attendance_record_duplicate_fee_express : $row->attendance_record_duplicate_fee)
            : ($mode === 'express' ? $row->attendance_record_new_fee_express : $row->attendance_record_new_fee));
    }

    /**
     * LOR (Letter of Recommendation) fee — new (first issue) or duplicate, in
     * the requested processing mode.
     */
    public static function resolveLorFee(bool $duplicate = false, string $mode = 'normal'): float
    {
        $row = self::globalRow();

        return (float) ($duplicate
            ? ($mode === 'express' ? $row->lor_duplicate_fee_express : $row->lor_duplicate_fee)
            : ($mode === 'express' ? $row->lor_new_fee_express : $row->lor_new_fee));
    }

    /**
     * MOI (Medium of Instruction) fee — new (first issue) or duplicate, in the
     * requested processing mode.
     */
    public static function resolveMoiFee(bool $duplicate = false, string $mode = 'normal'): float
    {
        $row = self::globalRow();

        return (float) ($duplicate
            ? ($mode === 'express' ? $row->moi_duplicate_fee_express : $row->moi_duplicate_fee)
            : ($mode === 'express' ? $row->moi_new_fee_express : $row->moi_new_fee));
    }

    /**
     * Consolidated Marksheet fee — new (first issue) or duplicate, in the
     * requested processing mode.
     */
    public static function resolveConsolidatedFee(bool $duplicate = false, string $mode = 'normal'): float
    {
        $row = self::globalRow();

        return (float) ($duplicate
            ? ($mode === 'express' ? $row->consolidated_duplicate_fee_express : $row->consolidated_duplicate_fee)
            : ($mode === 'express' ? $row->consolidated_new_fee_express : $row->consolidated_new_fee));
    }

    /**
     * Migration Card fee — new (first issue) or duplicate, in the requested
     * processing mode.
     */
    public static function resolveMigrationFee(bool $duplicate = false, string $mode = 'normal'): float
    {
        $row = self::globalRow();

        return (float) ($duplicate
            ? ($mode === 'express' ? $row->migration_duplicate_fee_express : $row->migration_duplicate_fee)
            : ($mode === 'express' ? $row->migration_new_fee_express : $row->migration_new_fee));
    }
}
