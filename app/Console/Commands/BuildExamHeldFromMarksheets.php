<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Exam Held records, built from the marksheets the office has already issued
 * (Old and 22-26 sections).
 *
 * Both sections had almost no exam-held rows — 3 for Old, 10 for 22-26 —
 * while thousands of marksheets had been issued carrying their own exam date
 * and date of issue. Approvals and reprints therefore had nothing to point
 * at, and every marksheet row was left with exam_held_id = NULL.
 *
 * This command reads the issued marksheets, groups them exactly as the Exam
 * Held screen does (department, course, session, year/semester, batch month,
 * the month the exam was held and the date the marksheet was issued), and
 * writes one record per real group. Nothing is invented: every date comes
 * from a marksheet that was actually issued, and a group whose student record
 * or dates are missing is reported, not guessed.
 *
 * The owner's rule for these two sections is that the date of publication and
 * the date of issue are the same day, so both columns are set from the
 * marksheet's date of issue — including on rows that already exist with two
 * different dates, which are corrected in place.
 *
 * Nothing is ever deleted. Existing rows are matched and completed; new rows
 * are added. Run with --dry-run first to see what it would do.
 */
class BuildExamHeldFromMarksheets extends Command
{
    protected $signature = 'academics:exam-held
        {--section=all : all, old or 226}
        {--dry-run : Report what would change and write nothing}
        {--no-link : Build the records but do not fill them into the marksheet rows}';

    protected $description = 'Build Exam Held records for the Old and 22-26 sections from the marksheets already issued';

    /**
     * Per section: where the issued marksheets, the per-semester status rows,
     * the exam-held records and the student records live. The two student
     * tables are the study-centre list and the head-office list; a student can
     * only be in one of them.
     */
    private const SECTIONS = [
        'old' => [
            'label' => 'Old',
            'submits' => 'old_marksheet_submits',
            'semesters' => 'old_marksheet_semesters',
            'exam_held' => 'exam_held_old',
            'students' => ['oldstudents_fromnew_institute', 'oldstudents_fromnew'],
        ],
        '226' => [
            'label' => '22-26',
            'submits' => 'old_marksheet_submits_22_26',
            'semesters' => 'old_marksheet_semesters_22_26',
            'exam_held' => 'exam_held_22_26',
            'students' => ['oldstudents_fromnew_institute_22_26', 'oldstudents_fromnew_22_26'],
        ],
    ];

    public function handle(): int
    {
        $section = strtolower((string) $this->option('section'));
        $sections = $section === 'all' ? array_keys(self::SECTIONS) : [$section];

        foreach ($sections as $key) {
            if (!isset(self::SECTIONS[$key])) {
                $this->error("Unknown section '{$key}'. Use all, old or 226.");

                return self::FAILURE;
            }
        }

        $dry = (bool) $this->option('dry-run');
        if ($dry) {
            $this->warn('Dry run — nothing will be written.');
        }

        foreach ($sections as $key) {
            $this->runSection($key, self::SECTIONS[$key], $dry);
        }

        return self::SUCCESS;
    }

    private function runSection(string $key, array $cfg, bool $dry): void
    {
        $this->newLine();
        $this->info("── {$cfg['label']} ──");

        foreach (['submits', 'semesters', 'exam_held'] as $need) {
            if (!Schema::hasTable($cfg[$need])) {
                $this->warn("  {$cfg[$need]} is not there — section skipped.");

                return;
            }
        }

        $students = $this->students($cfg['students']);
        if ($students === []) {
            $this->warn('  No student records found — section skipped.');

            return;
        }

        [$groups, $skipped] = $this->groups($cfg['submits'], $students);

        if ($groups === []) {
            $this->warn('  No issued marksheet carries both an exam date and a date of issue.');
        }

        $created = $updated = $kept = 0;
        $ids = [];
        $claimed = [];

        foreach ($groups as $g) {
            // Every record already in the table for this batch and exam month.
            // One batch month can legitimately hold several, when the office
            // issued its marksheets on more than one day.
            $existing = DB::table($cfg['exam_held'])
                ->where('department', $g['department'])
                ->where('course', $g['course'])
                ->where('session', $g['session'])
                ->where('batch', $g['batch'])
                ->where('exam_held', $g['exam_held'])
                ->where(function ($q) use ($g) {
                    $q->where('year', $g['year'])->orWhere('semester', $g['year']);
                })
                ->orderBy('id')
                ->get()
                ->reject(fn ($r) => isset($claimed[$r->id]));

            // Prefer the record that already carries this date of issue.
            $match = $existing->first(fn ($r) => (string) $r->date_of_issue === $g['date_of_issue'])
                ?: $existing->first();

            if ($match) {
                $claimed[$match->id] = true;
                $ids[$this->key($g)] = $match->id;

                // Publication and issue are the same day in these two sections.
                $fix = [];
                if ((string) $match->date_of_issue !== $g['date_of_issue']) {
                    $fix['date_of_issue'] = $g['date_of_issue'];
                }
                if ((string) $match->date_of_publication !== $g['date_of_issue']) {
                    $fix['date_of_publication'] = $g['date_of_issue'];
                }
                if ($fix === []) {
                    $kept++;

                    continue;
                }
                $this->line('  fix  ' . $this->describe($g)
                    . ' (was published ' . ($match->date_of_publication ?: '—')
                    . ', issued ' . ($match->date_of_issue ?: '—') . ')');
                if (!$dry) {
                    DB::table($cfg['exam_held'])->where('id', $match->id)->update($fix);
                }
                $updated++;

                continue;
            }

            if ($dry) {
                $created++;

                continue;
            }

            $newId = DB::table($cfg['exam_held'])->insertGetId([
                'department' => $g['department'],
                'course' => $g['course'],
                'session' => $g['session'],
                'year' => $g['year'],
                'semester' => null,
                'calendar_year' => null,
                'batch' => $g['batch'],
                'exam_held' => $g['exam_held'],
                'date_of_publication' => $g['date_of_issue'],
                'date_of_issue' => $g['date_of_issue'],
                'created_at' => now(),
            ]);
            $claimed[$newId] = true;
            $ids[$this->key($g)] = $newId;
            $created++;
        }

        $this->line(sprintf('  records: %d added, %d corrected, %d already right', $created, $updated, $kept));

        // Rows the office has to look at: nothing was written for them.
        foreach ($skipped as $why => $rows) {
            $this->warn(sprintf('  skipped — %s: %d marksheet rows (%d students)',
                $why, $rows['rows'], count($rows['students'])));
            $sample = array_slice(array_keys($rows['students']), 0, 10);
            if ($sample !== []) {
                $this->line('    ' . implode(', ', $sample) . (count($rows['students']) > 10 ? ', …' : ''));
            }
        }

        if ($this->option('no-link')) {
            return;
        }
        if ($dry) {
            $this->line('  (dry run — marksheet rows not linked)');
            $this->alignDates($cfg, true);

            return;
        }

        $this->linkSemesters($cfg, $groups, $ids, $students);
        $this->alignDates($cfg, false);
    }

    /**
     * The owner's rule for the Old and 22-26 sections: the date of publication
     * and the date of issue are the same day. This brings the last rows into
     * line — records no issued marksheet pointed at, and marksheet rows whose
     * publication date was recorded before their record was corrected. The
     * date of issue is the one that is printed, so it is the one kept; a row
     * that only has a publication date keeps that instead.
     */
    private function alignDates(array $cfg, bool $dry): void
    {
        foreach (['exam_held' => 'records', 'semesters' => 'marksheet rows'] as $which => $label) {
            $rows = DB::table($cfg[$which])
                ->select('id', 'date_of_publication', 'date_of_issue')
                ->where(function ($q) {
                    $q->whereColumn('date_of_publication', '!=', 'date_of_issue')
                        ->orWhere(fn ($w) => $w->whereNull('date_of_publication')->whereNotNull('date_of_issue'))
                        ->orWhere(fn ($w) => $w->whereNotNull('date_of_publication')->whereNull('date_of_issue'));
                })
                ->get();

            if ($rows->isEmpty()) {
                continue;
            }

            if (!$dry) {
                foreach ($rows as $row) {
                    $day = $this->day($row->date_of_issue) ?: $this->day($row->date_of_publication);
                    if ($day === null) {
                        continue;
                    }
                    DB::table($cfg[$which])->where('id', $row->id)
                        ->update(['date_of_publication' => $day, 'date_of_issue' => $day]);
                }
            }

            $this->line(sprintf('  %s: %d had publication and issue on different days%s',
                $label, $rows->count(), $dry ? ' (dry run — left as they are)' : ' — both set to the date of issue'));
        }
    }

    /** enrollment_no => [department, course, session, batch] */
    private function students(array $tables): array
    {
        $map = [];
        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            DB::table($table)
                ->select('enrollment_no', 'old_course_department', 'old_course', 'old_session', 'old_months')
                ->whereNotNull('enrollment_no')
                ->where('enrollment_no', '!=', '')
                ->orderBy('id')
                ->chunk(2000, function ($rows) use (&$map) {
                    foreach ($rows as $r) {
                        // First table wins: a student is only ever in one list,
                        // and if they are in both the centre record is the one
                        // the marksheet was issued against.
                        $map[$r->enrollment_no] ??= [
                            'department' => trim((string) $r->old_course_department),
                            'course' => trim((string) $r->old_course),
                            'session' => trim((string) $r->old_session),
                            'batch' => trim((string) $r->old_months),
                        ];
                    }
                });
        }

        return $map;
    }

    /**
     * One group per (department, course, session, year/semester, batch, exam
     * month, date of issue) found in the issued marksheets. The date of issue
     * is part of the key on purpose: when one batch's marksheets went out on
     * two different days, that is two records, not one averaged guess.
     */
    private function groups(string $submits, array $students): array
    {
        $groups = [];
        $skipped = [];

        $note = function (string $why, string $enrollment) use (&$skipped) {
            $skipped[$why] ??= ['rows' => 0, 'students' => []];
            $skipped[$why]['rows']++;
            $skipped[$why]['students'][$enrollment] = true;
        };

        DB::table($submits)
            ->select('enrollment_no', 'syllabus_year', 'main_examheld', 'exam_held_date', 'main_dateofissue', 'date_of_issue')
            ->orderBy('id')
            ->chunk(2000, function ($rows) use (&$groups, $students, $note) {
                foreach ($rows as $r) {
                    $enrollment = (string) $r->enrollment_no;
                    $student = $students[$enrollment] ?? null;
                    if (!$student) {
                        $note('no student record', $enrollment);

                        continue;
                    }
                    if ($student['course'] === '' || $student['batch'] === '' || $student['session'] === '') {
                        $note('student has no course, session or batch month', $enrollment);

                        continue;
                    }

                    $exam = $this->day($r->main_examheld) ?: $this->day($r->exam_held_date);
                    $issue = $this->day($r->main_dateofissue) ?: $this->day($r->date_of_issue);
                    if ($exam === null || $issue === null) {
                        $note('marksheet has no exam date or date of issue', $enrollment);

                        continue;
                    }

                    $term = $this->term((string) $r->syllabus_year);
                    if ($term === '') {
                        $note('marksheet has no year or semester', $enrollment);

                        continue;
                    }

                    $g = [
                        'department' => $student['department'],
                        'course' => $student['course'],
                        'session' => $student['session'],
                        'year' => $term,
                        'batch' => $student['batch'],
                        'exam_held' => substr($exam, 0, 7),
                        'date_of_issue' => $issue,
                    ];
                    $groups[$this->key($g)] ??= $g;
                }
            });

        return [$groups, $skipped];
    }

    /**
     * Fill the exam-held record into each marksheet's per-semester row. Only
     * empty fields are filled — a date the office has already recorded is
     * never overwritten.
     */
    private function linkSemesters(array $cfg, array $groups, array $ids, array $students): void
    {
        // The exam month and issue date of each student's own marksheet, per
        // semester, so a row is linked to the record its marks belong to.
        $byStudent = [];
        DB::table($cfg['submits'])
            ->select('enrollment_no', 'syllabus_year', 'main_examheld', 'exam_held_date', 'main_dateofissue', 'date_of_issue')
            ->orderBy('id')
            ->chunk(2000, function ($rows) use (&$byStudent) {
                foreach ($rows as $r) {
                    $exam = $this->day($r->main_examheld) ?: $this->day($r->exam_held_date);
                    $issue = $this->day($r->main_dateofissue) ?: $this->day($r->date_of_issue);
                    if ($exam === null || $issue === null) {
                        continue;
                    }
                    $byStudent[$r->enrollment_no . '|' . $this->term((string) $r->syllabus_year)]
                        ??= ['exam' => substr($exam, 0, 7), 'issue' => $issue];
                }
            });

        $linked = $filled = $missing = 0;

        DB::table($cfg['semesters'])
            ->select('id', 'enrollment_no', 'syllabus_year', 'semester_label', 'exam_held_id', 'exam_held_date', 'date_of_publication', 'date_of_issue')
            ->orderBy('id')
            ->chunk(500, function ($rows) use ($cfg, $groups, $ids, $students, $byStudent, &$linked, &$filled, &$missing) {
                foreach ($rows as $row) {
                    $term = $this->term((string) ($row->syllabus_year ?: $row->semester_label));
                    $student = $students[$row->enrollment_no] ?? null;
                    $marks = $byStudent[$row->enrollment_no . '|' . $term] ?? null;
                    if (!$student || !$marks || $term === '') {
                        $missing++;

                        continue;
                    }

                    $key = $this->key([
                        'department' => $student['department'],
                        'course' => $student['course'],
                        'session' => $student['session'],
                        'year' => $term,
                        'batch' => $student['batch'],
                        'exam_held' => $marks['exam'],
                        'date_of_issue' => $marks['issue'],
                    ]);
                    $id = $ids[$key] ?? null;
                    if (!$id) {
                        $missing++;

                        continue;
                    }

                    $set = [];
                    if (!$row->exam_held_id) {
                        $set['exam_held_id'] = $id;
                        $linked++;
                    }
                    if (trim((string) $row->exam_held_date) === '') {
                        $set['exam_held_date'] = $marks['exam'];
                    }
                    if (trim((string) $row->date_of_issue) === '') {
                        $set['date_of_issue'] = $marks['issue'];
                    }
                    if (trim((string) $row->date_of_publication) === '') {
                        $set['date_of_publication'] = $marks['issue'];
                    }
                    if ($set === []) {
                        continue;
                    }
                    if (!isset($set['exam_held_id'])) {
                        $filled++;
                    }
                    DB::table($cfg['semesters'])->where('id', $row->id)->update($set);
                }
            });

        $this->line(sprintf('  marksheet rows: %d linked, %d dates filled, %d left alone', $linked, $filled, $missing));
        if ($missing) {
            $this->line('    (left alone = no student record, no marks, or no matching exam-held record)');
        }
    }

    /** A stored date as Y-m-d, or null when it is empty or unreadable. */
    private function day($value): ?string
    {
        $value = trim((string) $value);
        if ($value === '' || str_starts_with($value, '0000')) {
            return null;
        }
        try {
            return \Carbon\Carbon::parse($value)->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * The year/semester label in the form the Exam Held screen stores and the
     * approval screens match on: "1st Semester" and "First Year" both become
     * "1st Year". Anything unrecognised is kept as it is rather than dropped.
     */
    private function term(string $label): string
    {
        $label = trim($label);
        if ($label === '') {
            return '';
        }
        $words = ['first' => 1, 'second' => 2, 'third' => 3, 'fourth' => 4, 'fifth' => 5, 'sixth' => 6,
            'seventh' => 7, 'eighth' => 8, 'ninth' => 9, 'tenth' => 10];
        $low = strtolower($label);
        foreach ($words as $word => $n) {
            if (str_contains($low, $word)) {
                return $this->ordinal($n) . ' Year';
            }
        }
        if (preg_match('/(\d+)/', $low, $m)) {
            return $this->ordinal((int) $m[1]) . ' Year';
        }

        return $label;
    }

    private function ordinal(int $n): string
    {
        $suffix = match (true) {
            $n % 100 >= 11 && $n % 100 <= 13 => 'th',
            $n % 10 === 1 => 'st',
            $n % 10 === 2 => 'nd',
            $n % 10 === 3 => 'rd',
            default => 'th',
        };

        return $n . $suffix;
    }

    private function key(array $g): string
    {
        return strtolower(implode('|', [
            $g['department'], $g['course'], $g['session'], $g['year'],
            $g['batch'], $g['exam_held'], $g['date_of_issue'],
        ]));
    }

    private function describe(array $g): string
    {
        return sprintf('%s · %s · %s · %s · %s · exam %s · issued %s',
            $g['course'], $g['session'], $g['year'], $g['batch'],
            $g['department'] ?: '(no department)', $g['exam_held'], $g['date_of_issue']);
    }
}
