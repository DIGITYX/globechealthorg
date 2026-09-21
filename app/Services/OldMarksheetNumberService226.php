<?php

namespace App\Services;

use App\Models\OldMarksheetSubmit226;

/**
 * Resolves / auto-generates the (serial_no, bar_code) pair for a 22-26
 * student's marksheets — the exact same flow as OldMarksheetNumberService but
 * against the 22-26 tables (old_marksheet_submits_22_26, oldstudents_*_22_26).
 *
 * Owner decision (2026-09-21): EVERY document gets its own unique sr.no +
 * barcode, unique across all three sections (see UniqueDocumentNumberService).
 *
 *   1. any serial/bar already stamped on this student's rows for the SAME
 *      semester wins (keeps re-saves stable and preserves imported values),
 *   2. otherwise a freshly generated unique pair.
 *
 * The admission row's serial_no / bar_code are the ADMISSION's identity only —
 * they are no longer copied onto marksheets.
 */
class OldMarksheetNumberService226
{
    /**
     * @return array{0: string, 1: string} [serial_no, bar_code]
     */
    public function resolve(string $enrollmentNo, ?string $syllabusYear = null): array
    {
        // 1) Values already stamped on this student's rows for the same semester
        if ($syllabusYear) {
            $sameSemester = OldMarksheetSubmit226::where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $syllabusYear)
                ->whereNotNull('serial_no')
                ->where('serial_no', '!=', '')
                ->whereNotNull('bar_code')
                ->where('bar_code', '!=', '')
                ->first();

            if ($sameSemester) {
                return [$sameSemester->serial_no, $sameSemester->bar_code];
            }
        }

        // 2) Fresh unique pair for THIS marksheet — unique across all sections.
        return UniqueDocumentNumberService::generatePair();
    }
}
