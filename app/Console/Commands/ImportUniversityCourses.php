<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\ClgUniversityCourse;

class ImportUniversityCourses extends Command
{
    protected $signature = 'university-courses:import';
    protected $description = 'Import university courses from clg_university_courses.sql';

    public function handle()
    {
        $sqlPath = base_path('clg_university_courses.sql');

        if (!file_exists($sqlPath)) {
            $this->error('SQL file not found: clg_university_courses.sql');
            return 1;
        }

        $sqlContent = file_get_contents($sqlPath);

        // Extract INSERT values using regex
        preg_match_all(
            '/INSERT\s+INTO\s+`clg_university_courses`\s*\([^)]+\)\s*VALUES\s*(.+?);/s',
            $sqlContent,
            $matches
        );

        if (empty($matches[1])) {
            $this->error('No INSERT statements found in SQL file.');
            return 1;
        }

        $valuesBlock = $matches[1][0];

        // Parse each row: (41, 'UG', 'B. Voc. in ...', ...)
        preg_match_all('/\((\d+),\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*\'([^\']*)\',\s*(\d+),\s*(NULL|\d+),\s*(NULL|\d+),\s*(NULL|\d+),\s*(NULL|\d+)\)/', $valuesBlock, $rows);

        if (empty($rows[0])) {
            $this->error('Could not parse course rows from SQL file.');
            return 1;
        }

        $imported = 0;
        $skipped = 0;

        $this->info('Importing university courses...');

        DB::transaction(function () use ($rows, &$imported, &$skipped) {
            $count = count($rows[0]);
            for ($i = 0; $i < $count; $i++) {
                $deleted = (int) $rows[7][$i];

                // Skip deleted courses
                if ($deleted === 1) {
                    $skipped++;
                    continue;
                }

                $originalId = (int) $rows[1][$i];

                // Skip if already imported (by original id check via course name)
                $exists = ClgUniversityCourse::where('course', $rows[3][$i])->exists();
                if ($exists) {
                    $skipped++;
                    continue;
                }

                ClgUniversityCourse::create([
                    'code'                     => $rows[2][$i],
                    'course'                   => $rows[3][$i],
                    'duration'                 => $rows[4][$i],
                    'eligibility'              => $rows[5][$i],
                    'certification_body'       => $rows[6][$i],
                    'deleted'                  => $deleted,
                    'student_fees'             => $rows[8][$i] === 'NULL' ? null : (int) $rows[8][$i],
                    'center_new_student_fees'  => $rows[9][$i] === 'NULL' ? null : (int) $rows[9][$i],
                    'center_old_student_fees'  => $rows[10][$i] === 'NULL' ? null : (int) $rows[10][$i],
                    'admission_fees'           => $rows[11][$i] === 'NULL' ? null : (int) $rows[11][$i],
                    'department'               => null,
                ]);

                $imported++;
            }
        });

        $this->info("Import complete!");
        $this->info("  Imported: {$imported}");
        $this->info("  Skipped:  {$skipped}");

        return 0;
    }
}
