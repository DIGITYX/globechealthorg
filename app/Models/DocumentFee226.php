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
        'transcript_duplicate_fee',
        'marksheet_duplicate_fee',
        'certificate_duplicate_fee',
        'lor_new_fee',
        'lor_duplicate_fee',
        'moi_new_fee',
        'moi_duplicate_fee',
        'consolidated_new_fee',
        'consolidated_duplicate_fee',
        'migration_new_fee',
        'migration_duplicate_fee',
    ];

    protected function casts(): array
    {
        return [
            'transcript_new_fee'         => 'decimal:2',
            'transcript_duplicate_fee'   => 'decimal:2',
            'marksheet_duplicate_fee'    => 'decimal:2',
            'certificate_duplicate_fee'  => 'decimal:2',
            'lor_new_fee'                => 'decimal:2',
            'lor_duplicate_fee'          => 'decimal:2',
            'moi_new_fee'                => 'decimal:2',
            'moi_duplicate_fee'          => 'decimal:2',
            'consolidated_new_fee'       => 'decimal:2',
            'consolidated_duplicate_fee' => 'decimal:2',
            'migration_new_fee'          => 'decimal:2',
            'migration_duplicate_fee'    => 'decimal:2',
        ];
    }

    /** The single global 22-26 fee row (auto-created on first use). */
    public static function globalRow(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    /**
     * Transcript fee for a 22-26 student — new (first issue) or duplicate.
     */
    public static function resolveTranscriptFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->transcript_duplicate_fee : $row->transcript_new_fee);
    }

    /**
     * LOR (Letter of Recommendation) fee — new (first issue) or duplicate.
     */
    public static function resolveLorFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->lor_duplicate_fee : $row->lor_new_fee);
    }

    /**
     * MOI (Medium of Instruction) fee — new (first issue) or duplicate.
     */
    public static function resolveMoiFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->moi_duplicate_fee : $row->moi_new_fee);
    }

    /**
     * Consolidated Marksheet fee — new (first issue) or duplicate.
     */
    public static function resolveConsolidatedFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->consolidated_duplicate_fee : $row->consolidated_new_fee);
    }

    /**
     * Migration Card fee — new (first issue) or duplicate.
     */
    public static function resolveMigrationFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->migration_duplicate_fee : $row->migration_new_fee);
    }
}
