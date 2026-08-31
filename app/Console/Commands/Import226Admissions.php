<?php

namespace App\Console\Commands;

use App\Models\ClgAdmission226;
use App\Models\OldStudentfromInstituteNew226;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Student 22-26 import — reads clg_admission.sql from the project root and:
 *
 *  1. Stores every row in the raw archive table clg_admission_22_26 (idempotent).
 *  2. Imports the rows that carry an enrollment number into
 *     oldstudents_fromnew_institute_22_26 as APPROVED, linked back via
 *     legacy_clg_admission_id — these are the "old data" rows that get the
 *     "Old" badge in the approved lists (same pattern as clg:import-old-admissions).
 */
class Import226Admissions extends Command
{
    protected $signature = 'student226:import-admissions {--dry-run : Show what would be imported without writing anything} {--clean : Truncate the 22-26 archive + delete imported legacy students first}';

    protected $description = 'Import clg_admission.sql into clg_admission_22_26 and the 22-26 student flow table as approved (old badge).';

    public function handle(): int
    {
        $file = base_path('clg_admission.sql');
        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return Command::FAILURE;
        }

        $dry = (bool) $this->option('dry-run');

        if ($this->option('clean')) {
            $this->line('  Clean: removing previously imported 22-26 legacy students...');
            if (!$dry) {
                OldStudentfromInstituteNew226::whereNotNull('legacy_clg_admission_id')->delete();
                DB::table('clg_admission_22_26')->truncate();
            }
            $this->info('  Removed imported 22-26 students and truncated clg_admission_22_26.');
            $this->newLine();
        }

        $rows = $this->parseInsertRows(file_get_contents($file));
        $this->line('Source rows parsed from clg_admission.sql: ' . count($rows));
        $this->newLine();

        // ── 1. Archive into clg_admission_22_26 ──
        $archived = 0;
        foreach ($rows as $row) {
            $id = (int) ($row['id'] ?? 0);
            if ($id <= 0) {
                continue;
            }
            if (ClgAdmission226::where('id', $id)->exists()) {
                continue;
            }
            $data = $this->archiveData($row);
            if ($dry) {
                $archived++;
                continue;
            }
            ClgAdmission226::create($data);
            $archived++;
        }
        $this->info("Archive clg_admission_22_26: {$archived} row(s) inserted." . ($dry ? ' [DRY RUN]' : ''));

        // ── 2. Import students (with enrollment no) into the flow table as approved ──
        $imported = 0;
        $skipped = 0;
        $seenEnrollments = [];
        foreach ($rows as $row) {
            // Clean first: the SQL dump stores NULL/empty as the literal 'NULL' / ''
            // strings, and both must be treated as "no enrollment" (they'd otherwise
            // collide on the unique enrollment_no index as empty strings).
            $enrollment = (string) ($this->clean($row['enrollment_number'] ?? null) ?? '');
            $id = (int) ($row['id'] ?? 0);

            // Same rule as the old-student import: only rows with an enrollment number.
            if ($enrollment === '' || $id <= 0) {
                $skipped++;
                continue;
            }

            // Skip deleted students (deleted = 1 in clg_admission)
            $deleted = (int) ($this->clean($row['deleted'] ?? null) ?? '0');
            if ($deleted === 1) {
                $deletedName = $this->clean($row['name'] ?? null) ?? '';
                $this->line("  ✗ Skipped (deleted): {$enrollment} — {$deletedName}");
                $skipped++;
                continue;
            }

            // Handle duplicate enrollment numbers in the SQL dump by appending a
            // suffix so both students are imported (e.g. G221000188 → G221000188-2).
            $originalEnrollment = $enrollment;
            if (isset($seenEnrollments[$enrollment])) {
                $seenEnrollments[$enrollment]++;
                $enrollment = $enrollment . '-' . $seenEnrollments[$enrollment];
                $this->line("  ⚠  Duplicate enrollment {$originalEnrollment} → using {$enrollment}");
            } else {
                $seenEnrollments[$enrollment] = 1;
            }

            $existing = OldStudentfromInstituteNew226::where('enrollment_no', $enrollment)
                ->orWhere('legacy_clg_admission_id', $id)
                ->first();
            if ($existing) {
                $this->line("  ⏭  Skipped (already imported, id={$existing->id}): {$enrollment}");
                $skipped++;
                continue;
            }

            $data = $this->mapRow($row);
            // Override enrollment_no with the potentially de-duplicated value
            $data['enrollment_no'] = $enrollment;

            if ($dry) {
                $this->line("  ● Would import: {$enrollment} — {$data['old_name']} | course={$data['old_course']}");
                $imported++;
                continue;
            }

            OldStudentfromInstituteNew226::create($data);
            $imported++;
            $this->info("  ✓ Imported: {$enrollment} — {$data['old_name']}");
        }

        $this->newLine();
        $this->info("Imported: {$imported}, skipped (no enrollment / already existing): {$skipped}" . ($dry ? ' [DRY RUN — nothing written]' : ''));

        return Command::SUCCESS;
    }

    /**
     * Whitelisted columns for the raw archive (mirrors clg_admission_22_26 schema).
     */
    private function archiveData(array $row): array
    {
        $columns = [
            'email_id', 'mobile_no', 'center_name', 'created_at', 'updated_at', 'status', 'deleted',
            'profile', 'password', 'admission_no', 'qualification', 'department', 'course', 'session',
            'name', 'father_name', 'mother_name', 'address', 'states', 'pin', 'caste', 'religion',
            'gender', 'challenged', 'nationality', 'aadhaar_number', 'dob', 'approved', 'rejected',
            'pending', 'duration', 'months', 'adhaar_pdf', 'enrollment_number', 'departmentName',
            'courseName', 'center', 'blood', 'present_address', 'present_state', 'present_pin_code',
            'session_session', 'certificate_serial_no', 'certificate_no', 'marksheet', 'certificate',
            'id_card', 'admit_card',
        ];
        $data = ['id' => (int) ($row['id'] ?? 0)];
        foreach ($columns as $col) {
            if (array_key_exists($col, $row)) {
                $data[$col] = $this->clean($row[$col]);
            }
        }
        return $data;
    }

    /**
     * Map a clg_admission row into an oldstudents_fromnew_institute_22_26 record.
     */
    private function mapRow(array $row): array
    {
        // NOTE: values from the SQL dump still carry their surrounding single quotes
        // ('Sneha.V' → Sneha.V). Always go through clean() — raw trim() leaves the
        // quotes in place and every imported field ends up wrapped (names, file paths…).
        $mobile = preg_replace('/\D/', '', (string) ($this->clean($row['mobile_no'] ?? null) ?? ''));

        return [
            'old_name' => (string) ($this->clean($row['name'] ?? null) ?? ''),
            'old_fathername' => (string) ($this->clean($row['father_name'] ?? null) ?? ''),
            'old_mothername' => (string) ($this->clean($row['mother_name'] ?? null) ?? ''),
            'old_email' => (string) ($this->clean($row['email_id'] ?? null) ?? ''),
            'old_mobile_number' => $mobile !== '' ? substr($mobile, 0, 10) : '',
            'old_aadhaar_no' => preg_replace('/\D/', '', (string) ($this->clean($row['aadhaar_number'] ?? null) ?? '')),
            'old_caste' => (string) ($this->clean($row['caste'] ?? null) ?? ''),
            'old_gender' => (string) ($this->clean($row['gender'] ?? null) ?? ''),
            'old_religion' => (string) ($this->clean($row['religion'] ?? null) ?? ''),
            'old_physicallychallenged' => (string) ($this->clean($row['challenged'] ?? null) ?? ''),
            'old_blood_grp' => (string) ($this->clean($row['blood'] ?? null) ?? ''),
            'old_course_department' => (string) $this->firstNonEmpty($row['departmentName'], $row['department'], null),
            'old_course' => (string) $this->firstNonEmpty($row['courseName'], $row['course'], null),
            // session_session is '' in the dump (not NULL) — a bare ?? would keep the
            // empty value and lose the real session. firstNonEmpty skips empties.
            'old_session' => (string) $this->firstNonEmpty($row['session_session'], $row['session'], null),
            'old_months' => (string) $this->firstNonEmpty($row['months'], null),
            'old_nationality' => (string) $this->firstNonEmpty($row['nationality'], null),
            'old_centre' => (string) $this->firstNonEmpty($row['center_name'], null),
            'old_dob' => $this->cleanDate($row['dob'] ?? null),
            'old_profile_img' => $this->clean($row['profile'] ?? null) ?: null,
            'old_aadhaar_img' => $this->clean($row['adhaar_pdf'] ?? null) ?: null,
            'old_village' => '',
            'old_post' => '',
            // present_* columns are '' in the dump — fall through to the filled address/pin/states
            'old_city' => (string) $this->firstNonEmpty($row['present_address'], $row['address'], null),
            'old_district' => '',
            'old_zip' => preg_replace('/\D/', '', (string) $this->firstNonEmpty($row['present_pin_code'], $row['pin'], null)),
            'old_state' => (string) $this->firstNonEmpty($row['present_state'], $row['states'], null),
            'serial_no' => (string) ($this->clean($row['certificate_serial_no'] ?? $row['admission_no'] ?? null) ?? ''),
            'bar_code' => (string) ($this->clean($row['admission_no'] ?? $row['certificate_serial_no'] ?? null) ?? ''),
            'application_no' => $this->uniqueApplicationNo(),
            'password' => $this->generateStrongPassword(8),
            'enrollment_no' => (string) ($this->clean($row['enrollment_number'] ?? null) ?? ''),
            'status' => 'approved',
            'legacy_clg_admission_id' => (int) $row['id'],
            // Academic details — the source only stores board/marks (no school names) and a
            // single qualification PDF (extracted from student.zip into old_student/).
            'old_class_tenschoolorinstitution' => '',
            'old_class_tenboardorcouncil' => (string) ($this->clean($row['tenth_board'] ?? null) ?? ''),
            'old_class_tenfullmarks' => $this->cleanInt($row['tenth_total_marks'] ?? null),
            'old_class_tenmarksobtained' => $this->cleanInt($row['tenth_marks_obtained'] ?? null),
            'old_class_tensupporteddocument' => $this->cleanAcademicDoc($row['qualification'] ?? null),
            'old_class_twschoolinstitution' => '',
            'old_class_twboardorcouncil' => (string) ($this->clean($row['twelve_board'] ?? null) ?? ''),
            'old_class_twfullmarks' => $this->cleanInt($row['twelve_total_marks'] ?? null),
            'old_class_twmarksobtained' => $this->cleanInt($row['twelve_marks_obtained'] ?? null),
            'old_class_twsupporteddocument' => null,
            'old_class_professionalinstitution' => '',
            'old_class_professionalboard' => (string) ($this->clean($row['other_board'] ?? null) ?? ''),
            'old_class_professionalfullmarks' => $this->cleanInt($row['other_total_marks'] ?? null),
            'old_class_professionalmarksobtained' => $this->cleanInt($row['other_marks_obtained'] ?? null),
            'old_class_professionalsupporteddocument' => null,
        ];
    }

    /**
     * Parse every "INSERT INTO `clg_admission` (`col1`, ...) VALUES (...),(...);"
     * statement in the file (the dump contains 29 separate INSERTs) into an
     * array of column → value arrays (raw strings, quotes kept).
     */
    private function parseInsertRows(string $sql): array
    {
        $rows = [];
        $pos = 0;
        $len = strlen($sql);
        $pattern = 'INSERT INTO `clg_admission`';

        while (($start = strpos($sql, $pattern, $pos)) !== false) {
            // column list: between the first "(" after the INSERT marker and its closing ")"
            $open = strpos($sql, '(', $start);
            if ($open === false) {
                break;
            }
            $close = strpos($sql, ')', $open);
            if ($close === false) {
                break;
            }
            $cols = array_map(fn ($c) => trim($c, " `"), explode(',', substr($sql, $open + 1, $close - $open - 1)));

            // values body: from after "VALUES" until the terminating ";"
            $valuesAt = stripos($sql, 'VALUES', $close);
            if ($valuesAt === false) {
                break;
            }
            $bodyStart = $valuesAt + 6;
            $semi = strpos($sql, ';', $bodyStart);
            if ($semi === false) {
                $semi = $len;
            }
            $body = substr($sql, $bodyStart, $semi - $bodyStart);

            $i = 0;
            $bLen = strlen($body);
            while ($i < $bLen) {
                while ($i < $bLen && (ctype_space($body[$i]) || $body[$i] === ',')) {
                    $i++;
                }
                if ($i >= $bLen || $body[$i] !== '(') {
                    break;
                }
                $j = $i + 1;
                $depth = 1;
                $inStr = false;
                while ($j < $bLen && $depth > 0) {
                    $c = $body[$j];
                    if ($inStr) {
                        if ($c === '\\' && $j + 1 < $bLen && ($body[$j + 1] === "'" || $body[$j + 1] === '\\')) {
                            $j += 2;
                            continue;
                        }
                        if ($c === "'") {
                            $inStr = false;
                        }
                    } else {
                        if ($c === "'") {
                            $inStr = true;
                        } elseif ($c === '(') {
                            $depth++;
                        } elseif ($c === ')') {
                            $depth--;
                        }
                    }
                    $j++;
                }
                $tuple = substr($body, $i + 1, $j - $i - 2);
                $vals = $this->splitTuple($tuple);
                if (count($cols) === count($vals)) {
                    $rows[] = array_combine($cols, $vals);
                }
                $i = $j;
            }

            $pos = $semi + 1;
        }
        return $rows;
    }

    private function splitTuple(string $tuple): array
    {
        $fields = [];
        $cur = '';
        $inStr = false;
        $len = strlen($tuple);
        for ($i = 0; $i < $len; $i++) {
            $c = $tuple[$i];
            if ($inStr) {
                if ($c === '\\' && $i + 1 < $len && ($tuple[$i + 1] === "'" || $tuple[$i + 1] === '\\')) {
                    $cur .= $tuple[$i + 1];
                    $i++;
                    continue;
                }
                if ($c === "'") {
                    $inStr = false;
                }
                $cur .= $c;
            } else {
                if ($c === "'") {
                    $inStr = true;
                    $cur .= $c;
                } elseif ($c === ',') {
                    $fields[] = trim($cur);
                    $cur = '';
                } else {
                    $cur .= $c;
                }
            }
        }
        if (trim($cur) !== '') {
            $fields[] = trim($cur);
        }
        return $fields;
    }

    private function clean(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $value = trim($value);
        if (strtoupper($value) === 'NULL') {
            return null;
        }
        if (strlen($value) >= 2 && $value[0] === "'" && substr($value, -1) === "'") {
            return substr($value, 1, -1);
        }
        return $value;
    }

    /**
     * First non-empty value among the given candidates (raw dump values allowed).
     * Unlike `??`, this also skips '' / 'NULL' so a filled fallback column (e.g.
     * session) is used even when the preferred column holds an empty string.
     */
    private function firstNonEmpty(mixed ...$values): ?string
    {
        foreach ($values as $value) {
            $cleaned = $this->clean($value === null ? null : (string) $value);
            if ($cleaned !== null && $cleaned !== '') {
                return $cleaned;
            }
        }
        return null;
    }

    /**
     * Academic support-document value must be a plain filename (e.g. 17175010541.pdf).
     * Rejects junk found in the source data (the typo 'qualificatioin' and full URLs)
     * so a --clean re-import doesn't reintroduce broken doc links in the view modal.
     */
    private function cleanAcademicDoc(?string $value): ?string
    {
        $cleaned = $this->clean($value);
        if ($cleaned === null || $cleaned === '') {
            return null;
        }
        // Reject the known typo and anything that is a URL / contains a path separator or scheme.
        if (strtolower($cleaned) === 'qualificatioin'
            || str_contains($cleaned, 'http')
            || str_contains($cleaned, '/')) {
            return null;
        }
        return $cleaned;
    }

    /**
     * Clean a numeric column (quoted or 'NULL') into an int, or null when empty/non-numeric.
     */
    private function cleanInt(mixed $value): ?int
    {
        $v = $this->clean($value === null ? null : (string) $value);
        if ($v === null || $v === '') {
            return null;
        }
        return is_numeric($v) ? (int) $v : null;
    }

    private function cleanDate(?string $date): ?string
    {
        // The dump stores dates quoted ('2000-09-27') — strip quotes first
        $date = trim((string) ($this->clean($date) ?? ''));
        if ($date === '' || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $date, $m)) {
            return $m[0];
        }
        $ts = strtotime(str_replace('/', '-', $date));
        return $ts ? date('Y-m-d', $ts) : null;
    }

    private function uniqueApplicationNo(): int
    {
        do {
            $no = random_int(1000000000, 9999999999);
        } while (OldStudentfromInstituteNew226::where('application_no', $no)->exists());

        return $no;
    }

    private function generateStrongPassword(int $length = 8): string
    {
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $digits = '0123456789';
        $special = '@#$!';
        $all = $upper . $lower . $digits . $special;
        $password = $upper[random_int(0, strlen($upper) - 1)]
            . $lower[random_int(0, strlen($lower) - 1)]
            . $digits[random_int(0, strlen($digits) - 1)]
            . $special[random_int(0, strlen($special) - 1)];
        for ($i = 4; $i < $length; $i++) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }
        return str_shuffle($password);
    }
}
