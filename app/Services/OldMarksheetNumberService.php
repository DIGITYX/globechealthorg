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
 * Mirrors the modern StudentDocumentService flow (one serial + one barcode per
 * semester marksheet, shared by every subject row of that semester) so old
 * students get the same behaviour as new students:
 *
 *   1. any serial/bar already stamped on this student's rows for the SAME
 *      semester wins (keeps re-saves stable and preserves the per-year serials
 *      imported from the legacy clg_old_marksheet_* tables),
 *   2. otherwise values from another semester of the same student,
 *   3. otherwise the student master row's serial_no / bar_code,
 *   4. otherwise a freshly generated unique pair (5-digit serial, 8-char
 *      barcode — same style as the legacy marksheet data), persisted back to
 *      the master row so the admin marksheet barcode view stays consistent.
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

        // 2) Values from any other semester of the same student
        $existing = OldMarksheetSubmit::where('enrollment_no', $enrollmentNo)
            ->whereNotNull('serial_no')
            ->where('serial_no', '!=', '')
            ->whereNotNull('bar_code')
            ->where('bar_code', '!=', '')
            ->first();

        if ($existing) {
            return [$existing->serial_no, $existing->bar_code];
        }

        // 3) Student master row values (set at admission / import)
        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first()
            ?? OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first();

        $serial = $student && !empty($student->serial_no) ? $student->serial_no : null;
        $bar    = $student && !empty($student->bar_code) ? $student->bar_code : null;

        // 4) Generate a unique pair (5-digit serial + 8-char barcode, legacy style)
        if (!$serial) {
            do {
                $serial = (string) rand(10000, 99999);
            } while ($this->serialExists($serial));
        }
        if (!$bar) {
            do {
                $bar = Str::upper(Str::random(8));
            } while ($this->barCodeExists($bar));
        }

        // Persist generated values back to the master row (fills in blanks only)
        if ($student) {
            $dirty = false;
            if (empty($student->serial_no) && $serial) {
                $student->serial_no = $serial;
                $dirty = true;
            }
            if (empty($student->bar_code) && $bar) {
                $student->bar_code = $bar;
                $dirty = true;
            }
            if ($dirty) {
                $student->save();
            }
        }

        return [$serial, $bar];
    }

    private function serialExists(string $serial): bool
    {
        return OldMarksheetSubmit::where('serial_no', $serial)->exists()
            || OldStudentfromInstituteNew::where('serial_no', $serial)->exists()
            || OldStudentfromNew::where('serial_no', $serial)->exists();
    }

    private function barCodeExists(string $bar): bool
    {
        return OldMarksheetSubmit::where('bar_code', $bar)->exists()
            || OldStudentfromInstituteNew::where('bar_code', $bar)->exists()
            || OldStudentfromNew::where('bar_code', $bar)->exists();
    }
}
