<?php

namespace App\Services;

use App\Models\OldMarksheetSubmit;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromNew;
use Illuminate\Support\Str;

/**
 * Resolves / auto-generates the (serial_no, bar_code) pair for an old student's
 * marksheets.
 *
 * Owner decision (2026-09-21): EVERY document — each year's marksheet AND the
 * certificate — carries its own unique sr.no + barcode. Uniqueness is checked
 * across ALL THREE sections (old students, student 22-26, new students) via
 * UniqueDocumentNumberService.
 *
 *   1. any serial/bar already stamped on this student's rows for the SAME
 *      semester wins (keeps re-saves stable and preserves the per-year serials
 *      imported from the legacy clg_old_marksheet_* tables),
 *   2. otherwise a freshly generated unique pair (5-digit serial, 8-char
 *      barcode — same style as the legacy marksheet data).
 *
 * The admission row's serial_no / bar_code are the ADMISSION's identity only —
 * they are no longer copied onto marksheets or the certificate.
 */
class OldMarksheetNumberService
{
    /**
     * @return array{0: string, 1: string} [serial_no, bar_code]
     */
    public function resolve(string $enrollmentNo, ?string $syllabusYear = null): array
    {
        // 1) Values already stamped on this student's rows for the same semester
        if ($syllabusYear) {
            $sameSemester = OldMarksheetSubmit::where('enrollment_no', $enrollmentNo)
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
        //    (Previously this borrowed another semester's pair or the admission
        //    row's serial, which made every document share one sr.no.)
        return UniqueDocumentNumberService::generatePair();
    }
}
