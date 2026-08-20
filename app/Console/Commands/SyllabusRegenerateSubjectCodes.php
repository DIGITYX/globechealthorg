<?php

namespace App\Console\Commands;

use App\Models\CreateCourse;
use App\Models\Syllabus;
use Illuminate\Console\Command;

class SyllabusRegenerateSubjectCodes extends Command
{
    protected $signature = 'syllabus:regenerate-subject-codes {--dry-run : Show what would change without saving}';

    protected $description = 'Renumber all existing syllabus subject codes to the current format (SHORT-01... for month courses, SHORT-101/201... per year for year courses)';

    public function handle()
    {
        $dryRun = (bool) $this->option('dry-run');

        $courses = Syllabus::query()->distinct()->pluck('course')->filter();
        if ($courses->isEmpty()) {
            $this->info('No syllabus rows found.');
            return self::SUCCESS;
        }

        $updated = 0;
        $skipped = 0;

        foreach ($courses as $courseName) {
            $course = CreateCourse::where('academic_course_name', $courseName)->first();
            if (!$course || empty($course->academic_course_short_name)) {
                $this->warn("SKIP course '{$courseName}': no matching course or no short name in create_courses");
                $skipped++;
                continue;
            }

            $short = strtoupper($course->academic_course_short_name);
            $isMonth = stripos((string) $course->choose_duration, 'month') !== false;
            $rows = Syllabus::where('course', $courseName)->orderBy('id')->get();

            if ($isMonth) {
                $seq = 0;
                foreach ($rows as $row) {
                    $seq++;
                    $newCode = $short . '-' . str_pad((string) $seq, 2, '0', STR_PAD_LEFT);
                    $updated += $this->apply($row, $newCode, $dryRun);
                }
                $this->line(sprintf('MONTH [%s] %d subject(s)', $courseName, $rows->count()));
            } else {
                // Group by the parsed year number so '1st Year' / ' 1st Year' can't produce duplicate codes
                $byYear = [];
                foreach ($rows as $row) {
                    if (preg_match('/^(\d+)/', (string) $row->year, $m)) {
                        $byYear[(int) $m[1]][] = $row;
                    } else {
                        $this->warn("SKIP #{$row->id} '{$row->subject_name}': year '{$row->year}' has no numeric year prefix");
                        $skipped++;
                    }
                }
                ksort($byYear);
                foreach ($byYear as $y => $group) {
                    $seq = 0;
                    foreach ($group as $row) {
                        $seq++;
                        $newCode = $short . '-' . str_pad((string) ($y * 100 + $seq), 3, '0', STR_PAD_LEFT);
                        $updated += $this->apply($row, $newCode, $dryRun);
                    }
                }
                $this->line(sprintf('YEAR  [%s] %d subject(s)', $courseName, $rows->count()));
            }
        }

        $this->newLine();
        if ($dryRun) {
            $this->info("[DRY-RUN] {$updated} subject code(s) would change, {$skipped} skipped. Run without --dry-run to apply.");
        } else {
            $this->info("Done: {$updated} subject code(s) updated, {$skipped} skipped.");
        }

        return self::SUCCESS;
    }

    private function apply(Syllabus $row, string $newCode, bool $dryRun): int
    {
        if ($row->subject_code === $newCode) {
            return 0;
        }
        $this->line(sprintf(
            '  #%-6d %-40s %-12s -> %s',
            $row->id,
            mb_substr($row->subject_name, 0, 40),
            (string) $row->subject_code,
            $newCode
        ));
        if (!$dryRun) {
            $row->subject_code = $newCode;
            $row->save();
        }
        return 1;
    }
}
