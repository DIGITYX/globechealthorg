<?php

namespace App\Console\Commands;

use App\Models\OldStudentfromInstituteNew;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportClgOldMarksheets extends Command
{
    protected $signature = 'clg:import-old-marksheets {--dry-run : Show counts without writing anything} {--clean : Delete previously imported legacy marksheet rows first, then re-import fresh}';

    protected $description = 'Import the 12 legacy marksheet SQL files (clg_old_marksheet_data_*/detail_*, 1st-6th) into old_marksheet_semesters + old_marksheet_submits (as approved) and archive raw rows into legacy_marksheet_data. Idempotent.';

    private const YEARS = [
        'first' => '1st Year',
        'second' => '2nd Year',
        'third' => '3rd Year',
        'forth' => '4th Year',
        'fifth' => '5th Year',
        'sixth' => '6th Year',
    ];

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');

        // ── Clean mode: remove previously imported legacy marksheets ──
        if ($this->option('clean')) {
            $this->clean();
        }

        $archived = 0;
        $semesters = 0;
        $submits = 0;

        // Cache of student header info (name / father / course) by enrollment
        $studentCache = [];

        foreach (self::YEARS as $suffix => $yearLabel) {
            $dataFile = base_path("clg_old_marksheet_data_{$suffix}.sql");
            $detailFile = base_path("clg_old_marksheet_detail_{$suffix}.sql");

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
                $student = $this->studentInfo($enrollment, $studentCache);

                // ── Semester record (approved) ──
                $semData = [
                    'enrollment_no' => $enrollment,
                    'syllabus_year' => $yearLabel,
                    'semester_label' => $yearLabel,
                    'marksheet_status' => 'approved',
                    'approved_at' => now(),
                    'exam_held_date' => $this->cleanStr($header['marksheet_date'] ?? ''),
                    'date_of_issue' => $this->cleanDate($header['marksheet_date'] ?? ''),
                ];
                if ($dry) {
                    $semesters++;
                } else {
                    DB::table('old_marksheet_semesters')->updateOrInsert(
                        ['enrollment_no' => $enrollment, 'syllabus_year' => $yearLabel],
                        $semData
                    );
                    $semesters++;
                }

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
                    if ($dry) {
                        $submits++;
                        continue;
                    }
                    DB::table('old_marksheet_submits')->updateOrInsert(
                        [
                            'enrollment_no' => $enrollment,
                            'syllabus_year' => $yearLabel,
                            'subject_name' => $subject,
                        ],
                        [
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
                        ]
                    );
                    $submits++;
                }
            }

            // ── Archive raw rows (every row keeps its own archive entry via row_key) ──
            foreach (array_merge($dataRows, $detailRows) as $r) {
                $e = trim((string) ($r['enrollment_number'] ?? ''));
                $table = $r['_table'] ?? '';
                if ($dry) {
                    $archived++;
                    continue;
                }
                DB::table('legacy_marksheet_data')->updateOrInsert(
                    [
                        'enrollment_no' => $e,
                        'syllabus_year' => $yearLabel,
                        'source_table' => $table,
                        'row_key' => (string) ($r['id'] ?? ''),
                    ],
                    [
                        'raw_json' => json_encode($r),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
                $archived++;
            }
        }

        $this->newLine();
        $this->info("Semesters: {$semesters}, subjects: {$submits}, archived rows: {$archived}" . ($dry ? ' [DRY RUN — nothing written]' : ''));
        $this->info('Done!');

        return Command::SUCCESS;
    }

    private function clean(): void
    {
        $legacyEnrollments = OldStudentfromInstituteNew::whereNotNull('legacy_clg_admission_id')
            ->pluck('enrollment_no');

        $sem = 0;
        $sub = 0;
        if ($legacyEnrollments->isNotEmpty()) {
            $sem = DB::table('old_marksheet_semesters')->whereIn('enrollment_no', $legacyEnrollments)->delete();
            $sub = DB::table('old_marksheet_submits')->whereIn('enrollment_no', $legacyEnrollments)->delete();
        }
        $archived = DB::table('legacy_marksheet_data')->count();
        DB::table('legacy_marksheet_data')->delete();

        $this->line("  Clean: removed {$sem} legacy semester(s), {$sub} legacy subject row(s), {$archived} archive row(s).");
        $this->newLine();
    }

    private function studentInfo(string $enrollment, array &$cache): array
    {
        if (isset($cache[$enrollment])) {
            return $cache[$enrollment];
        }
        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollment)->first();
        $cache[$enrollment] = [
            'name' => $student?->old_name ?: '',
            'father' => $student?->old_fathername ?: '',
            'course' => $student?->old_course ?: '',
        ];
        return $cache[$enrollment];
    }

    private function parseSqlRows(string $file): array
    {
        $sql = file_get_contents($file);
        if (!preg_match('/INSERT INTO `([^`]+)` \(([^)]+)\) VALUES\s*(.*?);/s', $sql, $m)) {
            return [];
        }
        $cols = array_map(fn ($c) => trim($c, " `"), explode(',', $m[2]));
        $parts = preg_split("/\n(?=\s*\()/", trim($m[3]));
        $rows = [];
        foreach ($parts as $p) {
            $p = rtrim(rtrim(trim($p), ','), ';');
            if ($p === '' || $p[0] !== '(' || substr($p, -1) !== ')') {
                continue;
            }
            $vals = $this->tokenize(substr($p, 1, -1));
            if (count($cols) === count($vals)) {
                $row = array_combine($cols, $vals);
                $row['_table'] = $m[1];
                $rows[] = $row;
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
