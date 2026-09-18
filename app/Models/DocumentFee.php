<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Document fees (transcript new/duplicate, marksheet duplicate, certificate
 * duplicate) — ONE global row shared by ALL old-academic courses. Fees are not
 * course-specific anymore; $course arguments are accepted (and ignored) so
 * existing call sites keep working.
 */
class DocumentFee extends Model
{
    protected $table = 'document_fees';

    protected $fillable = [
        'transcript_new_fee',
        'transcript_duplicate_fee',
        'marksheet_duplicate_fee',
        'certificate_duplicate_fee',
    ];

    protected function casts(): array
    {
        return [
            'transcript_new_fee'       => 'decimal:2',
            'transcript_duplicate_fee' => 'decimal:2',
            'marksheet_duplicate_fee'  => 'decimal:2',
            'certificate_duplicate_fee' => 'decimal:2',
        ];
    }

    /** The single global fee row (auto-created on first use). */
    public static function globalRow(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            [
                'transcript_new_fee'        => 0,
                'transcript_duplicate_fee'  => 0,
                'marksheet_duplicate_fee'   => 0,
                'certificate_duplicate_fee' => 0,
            ],
        );
    }

    /**
     * Resolve the transcript fee to charge for an old-student course.
     *
     * $duplicate = true charges the duplicate (re-issue) fee instead of the
     * first-time transcript fee. Returns 0.0 when no fee is set so callers
     * can show an explicit "fee not configured" message.
     */
    public static function resolveTranscriptFee(string $courseName, bool $duplicate = false): float
    {
        $row = self::globalRow();

        $amount = $duplicate ? $row->transcript_duplicate_fee : $row->transcript_new_fee;

        return (float) $amount;
    }

    /**
     * Duplicate fee for a document type of an old-student course.
     *
     * $docType = 'transcript' | 'marksheet' | 'certificate'. Returns 0.0 when
     * the fee is not configured.
     */
    public static function duplicateFeeFor(string $courseName, string $docType): float
    {
        $row = self::globalRow();

        $column = match ($docType) {
            'transcript' => $row->transcript_duplicate_fee,
            'marksheet' => $row->marksheet_duplicate_fee,
            'certificate' => $row->certificate_duplicate_fee,
            default => 0,
        };

        return (float) $column;
    }
}
