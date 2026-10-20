<?php

namespace App\Services;

use App\Models\DocumentAuthentication;
use App\Models\InstituteDocument;
use App\Models\MarksheetSubmit;
use App\Models\OldMarksheetSubmit;
use App\Models\OldMarksheetSubmit226;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromInstituteNew226;
use App\Models\OldStudentfromNew;
use App\Models\OldStudentfromNew226;
use App\Models\StudentDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Generates document identity numbers (serial no + barcode) whose uniqueness
 * is enforced ACROSS ALL THREE student sections — old students, student 22-26
 * and new students — so no two documents anywhere share a serial or barcode.
 *
 * Owner decision (2026-09-21): every document (each year's marksheet AND the
 * certificate) carries its own unique sr.no + barcode:
 *
 *   - A marksheet's pair is stamped when that marksheet is APPROVED (admin
 *     approves the semester) and applied to all its subject rows.
 *   - The certificate's pair is generated when the student's LAST marksheet
 *     is approved (every expected semester approved) and stored in the
 *     student row's certificate_serial_no / certificate_barcode columns.
 *   - Legacy stamped values (old-student imports) are never overwritten.
 */
class UniqueDocumentNumberService
{
    /**
     * Every table on the site that stores a document serial — admission rows
     * (old / 22-26, both panels), marksheet subject rows, the new-student
     * StudentDocument store and institute certificates (AFF). A generated
     * serial must exist in NONE of them, so EVERY generator on the site can
     * share this single source of truth.
     */
    public static function serialTaken(string $serial): bool
    {
        return OldMarksheetSubmit::where('serial_no', $serial)->exists()
            || OldStudentfromInstituteNew::where('serial_no', $serial)->exists()
            || OldStudentfromNew::where('serial_no', $serial)->exists()
            || OldMarksheetSubmit226::where('serial_no', $serial)->exists()
            || OldStudentfromInstituteNew226::where('serial_no', $serial)->exists()
            || OldStudentfromNew226::where('serial_no', $serial)->exists()
            || MarksheetSubmit::where('serial_no', $serial)->exists()
            || StudentDocument::where('serial_no', $serial)->exists()
            || InstituteDocument::where('serial_no', $serial)->exists()
            || DocumentAuthentication::where('document_serial_no', $serial)->exists();
    }

    /**
     * Barcode uniqueness spans the same sections. Old/22-26 documents use the
     * legacy 8-char alphanumeric style; StudentDocument rows use DOC- prefixed
     * values and student rows carry 10-digit ones, so collisions are checked
     * by exact value across all of them.
     */
    public static function barcodeTaken(string $bar): bool
    {
        return OldMarksheetSubmit::where('bar_code', $bar)->exists()
            || OldStudentfromInstituteNew::where('bar_code', $bar)->exists()
            || OldStudentfromNew::where('bar_code', $bar)->exists()
            || OldMarksheetSubmit226::where('bar_code', $bar)->exists()
            || OldStudentfromInstituteNew226::where('bar_code', $bar)->exists()
            || OldStudentfromNew226::where('bar_code', $bar)->exists()
            || MarksheetSubmit::where('bar_code', $bar)->exists()
            || StudentDocument::where('barcode_value', $bar)->exists()
            || InstituteDocument::where('barcode_value', $bar)->exists()
            || DocumentAuthentication::where('barcode_value', $bar)->exists();
    }

    /**
     * True when an Authentication No. is already in the registry (or would
     * collide with any other barcode — the registry's barcode_value equals its
     * auth_no, so the barcode space is checked too).
     */
    public static function authNoTaken(string $authNo): bool
    {
        return DocumentAuthentication::where('auth_no', $authNo)->exists()
            || self::barcodeTaken($authNo);
    }

    /**
     * Build a site-wide-unique 12-char Authentication No.
     *
     * Format: [section 2][document 2][year 2][random 6] — e.g. GNTR26A7K2T8.
     * Uppercase A-Z / 0-9 only; the 6-char suffix is drawn from a
     * cryptographically secure random source and regenerated until unique.
     */
    public static function uniqueAuthNo(string $sectionCode, string $documentCode, int $year): string
    {
        $yy = str_pad((string) ($year % 100), 2, '0', STR_PAD_LEFT);

        do {
            $suffix = self::mixedAlnum(6);
            $authNo = Str::upper($sectionCode) . Str::upper($documentCode) . $yy . $suffix;
        } while (self::authNoTaken($authNo));

        return $authNo;
    }

    /**
     * Random uppercase alphanumeric string of $len chars, GUARANTEED to contain
     * at least one letter AND at least one digit (never all-letters or
     * all-digits). Drawn from a cryptographically secure source (random_int).
     */
    private static function mixedAlnum(int $len = 6): string
    {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $digits  = '0123456789';
        $all     = $letters . $digits;

        $chars = [];
        // Seed one of each so the result is always a mix.
        $chars[] = $letters[random_int(0, strlen($letters) - 1)];
        $chars[] = $digits[random_int(0, strlen($digits) - 1)];
        for ($i = count($chars); $i < $len; $i++) {
            $chars[] = $all[random_int(0, strlen($all) - 1)];
        }
        // Fisher–Yates shuffle (CSPRNG) so the seeded letter/digit aren't fixed in place.
        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }

        return implode('', $chars);
    }

    /**
     * Generate a site-wide-unique 5-digit serial. Used by the admission-time
     * generators (institute/admin forms) and the document services alike.
     */
    public static function uniqueSerial(): string
    {
        do {
            $serial = (string) random_int(10000, 99999);
        } while (self::serialTaken($serial));

        return $serial;
    }

    /**
     * Generate a site-wide-unique 10-digit admission barcode.
     */
    public static function uniqueAdmissionBarcode(): string
    {
        do {
            $bar = (string) random_int(1000000000, 9999999999);
        } while (self::barcodeTaken($bar));

        return $bar;
    }

    /**
     * Admission / transcript year embedded in a transcript number.
     *
     * Recognises exactly the transcript-family forms used on this site:
     *   - new:          TR/{year}/5digits
     *   - legacy old:   RAHSC/TR/{year}/5digits
     *   - legacy dup:   RAHSC/TRD/{year}/5digits
     *
     * Returns the embedded year when the number is well-formed, or null for
     * any other document number (marksheet / certificate / LOR / MOI / …).
     */
    public static function transcriptYear(string $transcriptNo): ?int
    {
        $matched = preg_match('#^(?:RAHSC/)?(?:TR|TRD)/(\d{4})/\d{5}$#', $transcriptNo, $m);
        if (!$matched) {
            return null;
        }

        $year = (int) $m[1];
        if ($year >= 1900 && $year <= 2100) {
            return $year;
        }

        return null;
    }

    /**
     * Generate a unique (serial, barcode) pair — 5-digit serial + 8-char
     * alphanumeric barcode, the same style the legacy marksheet data used.
     *
     * @return array{0: string, 1: string}
     */
    public static function generatePair(): array
    {
        do {
            $bar = Str::upper(Str::random(8));
        } while (self::barcodeTaken($bar));

        return [self::uniqueSerial(), $bar];
    }

    /**
     * Issue a marksheet's own (serial, barcode) pair.
     *
     * Order of precedence for the serial/barcode of ONE semester marksheet:
     *   1. an already-stamped value on this semester's rows (legacy imports
     *      keep their authentic per-year numbers — never regenerated),
     *   2. a fresh unique pair from the cross-section generator.
     *
     * @return array{0: string, 1: string} [serial_no, bar_code]
     */
    public static function issueMarksheetPair(string $marksheetTable, string $enrollmentNo, string $syllabusYear): array
    {
        $existing = DB::table($marksheetTable)
            ->where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->whereNotNull('serial_no')->where('serial_no', '!=', '')
            ->whereNotNull('bar_code')->where('bar_code', '!=', '')
            ->first();

        if ($existing) {
            return [$existing->serial_no, $existing->bar_code];
        }

        return self::generatePair();
    }

    /**
     * Stamp a (serial, barcode) pair onto every subject row of one semester's
     * marksheet, then persist the pair to the marksheet-semester row too (if
     * the columns exist there). Rows that already carry a serial are untouched.
     */
    public static function stampMarksheet(string $marksheetTable, string $semesterTable, string $enrollmentNo, string $syllabusYear, string $serial, string $bar): void
    {
        DB::table($marksheetTable)
            ->where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->where(function ($q) {
                $q->whereNull('serial_no')->orWhere('serial_no', '=', '');
            })
            ->update(['serial_no' => $serial, 'bar_code' => $bar]);

        if (Schema::hasTable($semesterTable) && Schema::hasColumn($semesterTable, 'serial_no')) {
            DB::table($semesterTable)
                ->where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $syllabusYear)
                ->where(function ($q) {
                    $q->whereNull('serial_no')->orWhere('serial_no', '=', '');
                })
                ->update(['serial_no' => $serial, 'bar_code' => $bar]);
        }
    }

    /**
     * After a semester approval, if EVERY expected semester of the student is
     * now approved, issue the certificate's own unique pair once and store it
     * on the student row. Legacy students whose certificate columns were
     * imported (authentic legacy certificate numbers) are left untouched.
     *
     * @param string $studentTable  student master table name
     * @param string $marksheetTable marksheet subject-row table name
     * @param string $semesterTable marksheet-semester status table name
     * @param string $enrollmentNo
     * @param callable(): \Illuminate\Support\Collection $expectedTerms fn returning expected syllabus_year terms
     */
    public static function issueCertificatePairIfNeeded(string $studentTable, string $marksheetTable, string $semesterTable, string $enrollmentNo, callable $expectedTerms): void
    {
        // clg_admission (new students) keys its rows by enrollment_number and
        // names its certificate columns differently — resolve per-table.
        $isClgAdmission = $studentTable === 'clg_admission';
        $enrollmentColumn = $isClgAdmission ? 'enrollment_number' : 'enrollment_no';
        $barcodeColumn = $isClgAdmission ? 'certificate_barcode_serial_no' : 'certificate_barcode';

        $student = DB::table($studentTable)->where($enrollmentColumn, $enrollmentNo)->first();
        if (!$student) {
            return;
        }

        // Legacy / already-issued certificates keep their number.
        if (!empty($student->certificate_serial_no)) {
            return;
        }

        // A legacy student whose cert columns weren't backfilled yet: copy the
        // AUTHENTIC legacy certificate number from clg_admission_old (or the
        // 22-26 equivalent) instead of minting a new one.
        $legacyTable = match ($studentTable) {
            'oldstudents_fromnew_institute', 'oldstudents_fromnew' => 'clg_admission_old',
            'oldstudents_fromnew_institute_22_26', 'oldstudents_fromnew_22_26' => 'clg_admission_22_26',
            default => null,
        };
        if ($legacyTable !== null && !empty($student->legacy_clg_admission_id)) {
            // Read the student's OWN legacy admission row — the table depends on
            // the section (old → clg_admission_old, 22-26 → clg_admission_22_26).
            $legacy = DB::table($legacyTable)->find($student->legacy_clg_admission_id);
            $legacySerial = $legacy ? trim((string) ($legacy->certificate_serial_no ?? '')) : '';
            // The barcode column only exists on the old-admission table.
            $legacyBar = ($legacy && $legacyTable === 'clg_admission_old')
                ? trim((string) ($legacy->certificate_barcode_serial_no ?? ''))
                : '';
            if ($legacySerial !== '' || $legacyBar !== '') {
                $update = ['certificate_serial_no' => $legacySerial !== '' ? $legacySerial : null];
                if ($legacyBar !== '') {
                    $update[$barcodeColumn] = $legacyBar;
                }
                DB::table($studentTable)
                    ->where($enrollmentColumn, $enrollmentNo)
                    ->update($update);
                return;
            }

            // Legacy student the old system never certificated: keep the
            // marksheet-serial fallback — do NOT mint a new number.
            return;
        }

        $expected = $expectedTerms();
        if ($expected->isEmpty()) {
            return;
        }

        $approved = DB::table($semesterTable)
            ->where('enrollment_no', $enrollmentNo)
            ->where('marksheet_status', 'approved')
            ->pluck('syllabus_year')
            ->unique();

        if ($expected->diff($approved)->isNotEmpty()) {
            return; // not the last marksheet — certificate waits
        }

        [$serial, $bar] = self::generatePair();

        DB::table($studentTable)
            ->where($enrollmentColumn, $enrollmentNo)
            ->update(['certificate_serial_no' => $serial, $barcodeColumn => $bar]);
    }
}
