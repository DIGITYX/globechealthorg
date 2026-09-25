<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Document fees for the NEW STUDENT section — ONE global row, separate from
 * the old-student and 22-26 fee tables. Covers the transcript plus the
 * new-student documents: LOR (Letter of Recommendation), MOI (Medium of
 * Instruction), Consolidated Marksheet and Migration Card. Each document has
 * a NEW fee (first issue) and a DUPLICATE fee (re-issue); marksheets and the
 * certificate have their own duplicate fee columns.
 */
class DocumentFeeNew extends Model
{
    protected $table = 'document_fees_new';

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

    /** The single global new-student fee row (auto-created on first use). */
    public static function globalRow(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    /** Transcript fee — new (first issue) or duplicate. */
    public static function resolveTranscriptFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->transcript_duplicate_fee : $row->transcript_new_fee);
    }

    public static function resolveLorFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->lor_duplicate_fee : $row->lor_new_fee);
    }

    public static function resolveMoiFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->moi_duplicate_fee : $row->moi_new_fee);
    }

    public static function resolveConsolidatedFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->consolidated_duplicate_fee : $row->consolidated_new_fee);
    }

    public static function resolveMigrationFee(bool $duplicate = false): float
    {
        $row = self::globalRow();

        return (float) ($duplicate ? $row->migration_duplicate_fee : $row->migration_new_fee);
    }

    /** Duplicate marksheet copy fee (per semester copy). */
    public static function resolveMarksheetDuplicateFee(): float
    {
        return (float) self::globalRow()->marksheet_duplicate_fee;
    }

    /** Duplicate certificate fee. */
    public static function resolveCertificateDuplicateFee(): float
    {
        return (float) self::globalRow()->certificate_duplicate_fee;
    }
}
