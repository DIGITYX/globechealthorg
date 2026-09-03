<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentFee extends Model
{
    protected $table = 'document_fees';

    protected $fillable = [
        'department',
        'course',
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

    /**
     * Resolve the transcript fee to charge for an old-student course.
     *
     * $duplicate = true charges the duplicate (re-issue) fee instead of the
     * first-time transcript fee. Returns 0.0 when no fee row exists so callers
     * can show an explicit "fee not configured" message.
     */
    public static function resolveTranscriptFee(string $courseName, bool $duplicate = false): float
    {
        $row = self::where('course', $courseName)->first();

        if (!$row) {
            return 0.0;
        }

        $amount = $duplicate ? $row->transcript_duplicate_fee : $row->transcript_new_fee;

        return (float) $amount;
    }

    /**
     * Duplicate fee for a document type of an old-student course.
     *
     * $docType = 'transcript' | 'marksheet' | 'certificate'. Returns 0.0 when
     * no fee row / column is configured.
     */
    public static function duplicateFeeFor(string $courseName, string $docType): float
    {
        $row = self::where('course', $courseName)->first();

        if (!$row) {
            return 0.0;
        }

        $column = match ($docType) {
            'transcript' => $row->transcript_duplicate_fee,
            'marksheet' => $row->marksheet_duplicate_fee,
            'certificate' => $row->certificate_duplicate_fee,
            default => 0,
        };

        return (float) $column;
    }
}
