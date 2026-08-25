<?php

namespace App\Console\Commands;

use App\Models\OldStudentfromInstituteNew226;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportClgNewMarksheets extends Command
{
    protected $signature = 'clg:import-new-marksheets {--dry-run : Show counts without writing anything} {--clean : Delete previously imported 22-26 legacy marksheet rows first, then re-import fresh}';

    protected $description = 'Import the 22-26 marksheet SQL files (clg_new_marksheet_data_*/detail_*, 1st-6th) into old_marksheet_semesters_22_26 + old_marksheet_submits_22_26 (as approved) and archive raw rows into legacy_marksheet_data_22_26. Idempotent.';

    private const YEARS = [
        'first' => '1st Semester',
        'second' => '2nd Semester',
        'third' => '3rd Semester',
        'forth' => '4th Semester',
        'fifth' => '5th Semester',
        'sixth' => '6th Semester',
    ];

    private const BATCH = 500;

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');

        // ── Clean mode: remove previously imported 22-26 legacy marksheets ──
        if ($this->option('clean')) {
            $this->clean();
        }

        // ── Header cache: clg_new_marksheet.sql (student_name/father/course per enrolment) ──
        $headerMap = [];
        $headerFile = base_path('clg_new_marksheet.sql');
        if (file_exists($headerFile)) {
            foreach ($this->parseSqlRows($headerFile) as $r) {
                $e = trim((string) ($r['enrolmentno'] ?? ''));
                if ($e !== '' && !isset($headerMap[$e])) {
                    $headerMap[$e] = $r;
                }
            }
            $this->line('— Header rows from clg_new_marksheet.sql: ' . count($headerMap));
        }

        $archived = 0;
        $semesters = 0;
        $submits = 0;

        $semBatches = [];
        $subBatches = [];
        $archBatches = [];

        // Cache of student header info (name / father / course) by enrollment
        $studentCache = [];

        foreach (self::YEARS as $suffix => $yearLabel) {
            $dataFile = base_path("clg_new_marksheet_data_{$suffix}.sql");
            $detailFile = base_path("clg_new_marksheet_detail_{$suffix}.sql");

            $dataRows = file_exists($dataFile) ? $this->parseSqlRows($dataFile) : [];
            $detailRows = file_exists($detailFile) ? $this->parseSqlRows($detailFile) : [];

            $this->line("— {$yearLabel}: {$this->n($dataRows)} data row(s), {$this->n($detailRows)} subject row(s)");

            // Header per enrollment (first occurrence wins)
            $dataByEnr = [];
            foreach ($dataRows as $r) {
                $e = trim((string) ($r['enrollment_number'] ?? ''));
                if ($e !== '' && !isset($dataByEnr[$e])) {
                    $dataByEnr[$e] = $r;
                }
            }

            // All enrollments for this year (data ∪ detail)
            $enrollments = array_keys($dataByEnr);
            foreach ($detailRows as $r) {
                $e = trim((string) ($r['enrollment_number'] ?? ''));
                if ($e !== '') {
                    $enrollments[] = $e;
                }
            }
            $enrollments = array_unique($enrollments);

            foreach ($enrollments as $enrollment) {
                $header = $dataByEnr[$enrollment] ?? [];
                $student = $this->studentInfo($enrollment, $studentCache, $headerMap);

                // ── Semester record (approved) ──
                $semBatches[] = [
                    'enrollment_no' => $enrollment,
                    'syllabus_year' => $yearLabel,
                    'semester_label' => $this->cleanStr($header['term'] ?? '') !== ''
                        ? $this->cleanStr($header['term'])
                        : $yearLabel,
                    'marksheet_status' => 'approved',
                    'approved_at' => now(),
                    'exam_held_date' => $this->cleanStr($header['marksheet_date'] ?? ''),
                    'date_of_issue' => $this->cleanDate($header['marksheet_date'] ?? ''),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $semesters++;

                // ── Subject rows ──
                foreach ($detailRows as $r) {
                    $e = trim((string) ($r['enrollment_number'] ?? ''));
                    if ($e !== $enrollment) {
                        continue;
                    }
                    $subject = trim((string) ($r['subject'] ?? ''));
                    if ($subject === '') {
                        continue;
                    }
                    $subBatches[] = [
                        'enrollment_no' => $enrollment,
                        'student_name' => $student['name'],
                        'father_name' => $student['father'],
                        'course_name' => $student['course'],
                        'syllabus_year' => $yearLabel,
                        'subject_name' => $subject,
                        'theory_max_marks' => $this->nullInt($r['theory_maximum_marks'] ?? null),
                        'practical_max_marks' => $this->nullInt($r['practical_maximum_marks'] ?? null),
                        'theory_marks' => $this->nullInt($r['theory_marks'] ?? null),
                        'practical_marks' => $this->nullInt($r['practical_marks'] ?? null),
                        'total_marks' => $this->nullInt($r['total_marks'] ?? null),
                        'result' => $this->cleanStr($r['result'] ?? ''),
                        'grade' => $this->cleanStr($r['grade'] ?? ''),
                        'grade_point' => $this->cleanStr($r['grade_point'] ?? ''),
                        'subject_code' => $this->cleanStr($r['subject_code'] ?? ''),
                        'date_of_issue' => $this->cleanDate($r['marksheet_date'] ?? ''),
                        'main_dateofissue' => $this->cleanDate($r['marksheet_date'] ?? ''),
                        'exam_held_date' => $this->cleanDate($r['exam_date'] ?? ''),
                        'main_examheld' => $this->cleanDate($r['exam_date'] ?? ''),
                        'serial_no' => $this->cleanStr($header['serial_no'] ?? ''),
                        'bar_code' => $this->cleanStr($header['barcode_serial_no'] ?? ''),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $submits++;
                }

                // ── Copy semester + submit rows for duplicate enrollments ──
                // If another student in oldstudents_fromnew_institute_22_26 has
                // the same base enrollment (e.g. G221000188-2), copy the data.
                $dupes = $this->findDuplicateEnrollments($enrollment);
                foreach ($dupes as $dupeEnrollment) {
                    $dupeStudent = $this->studentInfo($dupeEnrollment, $studentCache, $headerMap);

                    // Copy semester row
                    $semBatches[] = [
                        'enrollment_no' => $dupeEnrollment,
                        'syllabus_year' => $yearLabel,
                        'semester_label' => $this->cleanStr($header['term'] ?? '') !== ''
                            ? $this->cleanStr($header['term'])
                            : $yearLabel,
                        'marksheet_status' => 'approved',
                        'approved_at' => now(),
                        'exam_held_date' => $this->cleanStr($header['marksheet_date'] ?? ''),
                        'date_of_issue' => $this->cleanDate($header['marksheet_date'] ?? ''),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $semesters++;

                    // Copy submit rows
                    foreach ($detailRows as $r) {
                        $e = trim((string) ($r['enrollment_number'] ?? ''));
                        if ($e !== $enrollment) {
                            continue;
                        }
                        $subject = trim((string) ($r['subject'] ?? ''));
                        if ($subject === '') {
                            continue;
                        }
                        $subBatches[] = [
                            'enrollment_no' => $dupeEnrollment,
                            'student_name' => $dupeStudent['name'],
                            'father_name' => $dupeStudent['father'],
                            'course_name' => $dupeStudent['course'],
                            'syllabus_year' => $yearLabel,
                            'subject_name' => $subject,
                            'theory_max_marks' => $this->nullInt($r['theory_maximum_marks'] ?? null),
                            'practical_max_marks' => $this->nullInt($r['practical_maximum_marks'] ?? null),
                            'theory_marks' => $this->nullInt($r['theory_marks'] ?? null),
                            'practical_marks' => $this->nullInt($r['practical_marks'] ?? null),
                            'total_marks' => $this->nullInt($r['total_marks'] ?? null),
                            'result' => $this->cleanStr($r['result'] ?? ''),
                            'grade' => $this->cleanStr($r['grade'] ?? ''),
                            'grade_point' => $this->cleanStr($r['grade_point'] ?? ''),
                            'subject_code' => $this->cleanStr($r['subject_code'] ?? ''),
                            'date_of_issue' => $this->cleanDate($r['marksheet_date'] ?? ''),
                            'main_dateofissue' => $this->cleanDate($r['marksheet_date'] ?? ''),
                            'exam_held_date' => $this->cleanDate($r['exam_date'] ?? ''),
                            'main_examheld' => $this->cleanDate($r['exam_date'] ?? ''),
                            'serial_no' => $this->cleanStr($header['serial_no'] ?? ''),
                            'bar_code' => $this->cleanStr($header['barcode_serial_no'] ?? ''),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        $submits++;
                    }
                    $this->line("  ⚠  Copied {$yearLabel} for duplicate: {$dupeEnrollment} — {$dupeStudent['name']}");
                }
            }

            // ── Archive raw rows (every row keeps its own archive entry via row_key) ──
            foreach (array_merge($dataRows, $detailRows) as $r) {
                $e = trim((string) ($r['enrollment_number'] ?? ''));
                $archBatches[] = [
                    'enrollment_no' => $e,
                    'syllabus_year' => $yearLabel,
                    'source_table' => $r['_table'] ?? '',
                    'row_key' => (string) ($r['id'] ?? ''),
                    'raw_json' => json_encode($r),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $archived++;
            }
        }

        // ── Write everything (chunked insertOrIgnore — idempotent, fast) ──
        if (!$dry) {
            $this->flushBatches($semBatches, 'old_marksheet_semesters_22_26');
            $this->flushBatches($subBatches, 'old_marksheet_submits_22_26');
            $this->flushBatches($archBatches, 'legacy_marksheet_data_22_26');
        }

        $this->newLine();
        $this->info("Semesters: {$semesters}, subjects: {$submits}, archived rows: {$archived}" . ($dry ? ' [DRY RUN — nothing written]' : ''));
        $this->info('Done!');

        return Command::SUCCESS;
    }

    private function flushBatches(array &$batches, string $table): void
    {
        foreach (array_chunk($batches, self::BATCH) as $chunk) {
            DB::table($table)->insertOrIgnore($chunk);
        }
        $batches = [];
    }

    private function clean(): void
    {
        $legacyEnrollments = OldStudentfromInstituteNew226::whereNotNull('legacy_clg_admission_id')
            ->pluck('enrollment_no');

        $sem = 0;
        $sub = 0;
        if ($legacyEnrollments->isNotEmpty()) {
            $sem = DB::table('old_marksheet_semesters_22_26')->whereIn('enrollment_no', $legacyEnrollments)->delete();
            $sub = DB::table('old_marksheet_submits_22_26')->whereIn('enrollment_no', $legacyEnrollments)->delete();
        }
        $archived = DB::table('legacy_marksheet_data_22_26')->count();
        DB::table('legacy_marksheet_data_22_26')->delete();

        $this->line("  Clean: removed {$sem} legacy semester(s), {$sub} legacy subject row(s), {$archived} archive row(s).");
        $this->newLine();
    }

    private function studentInfo(string $enrollment, array &$cache, array $headerMap): array
    {
        if (isset($cache[$enrollment])) {
            return $cache[$enrollment];
        }

        // Try exact enrollment first
        $student = OldStudentfromInstituteNew226::where('enrollment_no', $enrollment)->first();

        // If not found and enrollment has -2 (or -N) suffix, try the original
        if (!$student && preg_match('/-\d+$/', $enrollment)) {
            $originalEnrollment = preg_replace('/-\d+$/', '', $enrollment);
            $student = OldStudentfromInstituteNew226::where('enrollment_no', $originalEnrollment)->first();
        }

        if ($student) {
            $cache[$enrollment] = [
                'name' => $student->old_name ?: '',
                'father' => $student->old_fathername ?: '',
                'course' => $student->old_course ?: '',
            ];
            return $cache[$enrollment];
        }

        // Fallback: header rows from clg_new_marksheet.sql (try both -2 and original)
        $h = $headerMap[$enrollment] ?? null;
        if (!$h && preg_match('/-\d+$/', $enrollment)) {
            $h = $headerMap[preg_replace('/-\d+$/', '', $enrollment)] ?? null;
        }
        $cache[$enrollment] = [
            'name' => $this->cleanStr($h['student_name'] ?? ''),
            'father' => $this->cleanStr($h['fathers_name'] ?? ''),
            'course' => $this->cleanStr($h['course_name'] ?? ''),
        ];
        return $cache[$enrollment];
    }

    /**
     * Find other students in oldstudents_fromnew_institute_22_26 that share
     * the same base enrollment (e.g. G221000188 → G221000188-2).
     * Returns the duplicate enrollment numbers (excluding the original).
     */
    private function findDuplicateEnrollments(string $enrollment): array
    {
        $baseEnrollment = preg_replace('/-\d+$/', '', $enrollment);

        // If this enrollment already has a suffix, we're the duplicate — skip
        if ($baseEnrollment !== $enrollment) {
            return [];
        }

        $dupes = OldStudentfromInstituteNew226::where('enrollment_no', 'LIKE', $baseEnrollment . '-%')
            ->pluck('enrollment_no')
            ->toArray();

        return array_values(array_filter($dupes, fn($e) => $e !== $enrollment));
    }

    /**
     * Parse EVERY "INSERT INTO `table` (cols) VALUES (...),(...);" statement in
     * the file (the 22-26 dumps contain up to 28 separate INSERTs) into an
     * array of column → value arrays (quotes stripped, 'NULL' → null).
     */
    private function parseSqlRows(string $file): array
    {
        $sql = file_get_contents($file);
        $rows = [];
        $offset = 0;
        $len = strlen($sql);

        while (preg_match('/INSERT INTO `([^`]+)` \(([^)]+)\) VALUES/s', $sql, $m, PREG_OFFSET_CAPTURE, $offset)) {
            $table = $m[1][0];
            $cols = array_map(fn ($c) => trim($c, " `"), explode(',', $m[2][0]));
            $bodyStart = stripos($sql, 'VALUES', $m[0][1]) + 6;
            $semi = strpos($sql, ';', $bodyStart);
            $body = $semi === false ? substr($sql, $bodyStart) : substr($sql, $bodyStart, $semi - $bodyStart);

            $parts = preg_split("/\n(?=\s*\()/", trim($body));
            foreach ($parts as $p) {
                $p = rtrim(rtrim(trim($p), ','), ';');
                if ($p === '' || $p[0] !== '(' || substr($p, -1) !== ')') {
                    continue;
                }
                $vals = $this->tokenize(substr($p, 1, -1));
                if (count($cols) === count($vals)) {
                    $row = array_combine($cols, $vals);
                    $row['_table'] = $table;
                    $rows[] = $row;
                }
            }

            $offset = $semi === false ? $len : $semi + 1;
            if ($offset >= $len) {
                break;
            }
        }
        return $rows;
    }

    private function tokenize(string $inner): array
    {
        $vals = [];
        $cur = '';
        $len = strlen($inner);
        $inStr = false;
        for ($i = 0; $i < $len; $i++) {
            $ch = $inner[$i];
            if ($inStr) {
                if ($ch === '\\' && $i + 1 < $len) {
                    $cur .= $inner[$i + 1];
                    $i++;
                } elseif ($ch === "'") {
                    $inStr = false;
                } else {
                    $cur .= $ch;
                }
            } else {
                if ($ch === "'") {
                    $inStr = true;
                    $cur .= $ch;
                } elseif ($ch === ',') {
                    $vals[] = trim($cur);
                    $cur = '';
                } else {
                    $cur .= $ch;
                }
            }
        }
        $vals[] = trim($cur);
        return array_map(fn ($v) => ($v === 'NULL') ? null : trim($v, "'\""), $vals);
    }

    private function n(array $rows): int
    {
        return count($rows);
    }

    private function cleanStr(?string $v): string
    {
        return trim((string) $v);
    }

    private function cleanDate(?string $date): ?string
    {
        $date = trim((string) $date);
        if ($date === '' || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $date, $m)) {
            return $m[0];
        }
        $ts = strtotime(str_replace('/', '-', $date));
        return $ts ? date('Y-m-d', $ts) : null;
    }

    private function nullInt($v): ?int
    {
        if ($v === null || trim((string) $v) === '' || trim((string) $v) === 'NULL') {
            return null;
        }
        return (int) $v;
    }
}
