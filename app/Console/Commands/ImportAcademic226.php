<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Import the provided SQL dumps (clg_department_old.sql, clg_skill_development.sql)
 * into the new academic 22-26 tables (clg_department_22_26, clg_skill_development_22_26).
 *
 * The dumps are standard phpMyAdmin exports. The skill development dump contains
 * a `certification_body` column that no longer exists in the app schema — it is
 * skipped during import. The department column is populated from the department
 * that exists in the department dump.
 */
class ImportAcademic226 extends Command
{
    protected $signature = 'academic:import-226 {--clean : Truncate 22-26 tables before importing}';

    protected $description = 'Import clg_department_old.sql and clg_skill_development.sql data into the 22-26 academic tables';

    public function handle(): int
    {
        $deptFile = base_path('clg_department_old.sql');
        $courseFile = base_path('clg_skill_development.sql');

        if (!file_exists($deptFile) || !file_exists($courseFile)) {
            $this->error('SQL files not found. Expected: clg_department_old.sql, clg_skill_development.sql');
            return 1;
        }

        if ($this->option('clean')) {
            DB::table('clg_department_22_26')->truncate();
            DB::table('clg_skill_development_22_26')->truncate();
            $this->info('Truncated clg_department_22_26 and clg_skill_development_22_26.');
        }

        // ── Departments ──
        $deptRows = $this->parseInsertRows(file_get_contents($deptFile));
        $deptImported = 0;
        foreach ($deptRows as $row) {
            // dump columns: status, deleted, id, created_at, department
            // status is forced to 1 (active) so the department appears in all
            // dropdowns/filters that use where('status', 1) — matching how the
            // old academic section behaves (its imported dept has status=1).
            DB::table('clg_department_22_26')->insert([
                'status'              => 1,
                'deleted'             => (int) ($row[1] ?? 0),
                'id'                  => (int) ($row[2] ?? 0),
                'created_at'          => $this->clean($row[3] ?? null),
                'department'          => $this->clean($row[4] ?? null),
                'is_visible'          => 1,
                'department_content'  => null,
            ]);
            $deptImported++;
        }
        $this->info("Imported {$deptImported} department(s) into clg_department_22_26.");

        // ── Courses ──
        $courseRows = $this->parseInsertRows(file_get_contents($courseFile));
        $courseImported = 0;
        // Determine the department name to attach: use the first (only) department
        // from the department dump.
        $departmentName = DB::table('clg_department_22_26')->where('deleted', 0)->value('department')
            ?? 'Skill Development Courses';

        foreach ($courseRows as $row) {
            // dump columns: id, short_name, course, duration, eligibility,
            //               certification_body(→ skipped), deleted, student_fees,
            //               center_new_student_fees, center_old_student_fees, consultant_fees
            DB::table('clg_skill_development_22_26')->insert([
                'id'                    => (int) ($row[0] ?? 0),
                'short_name'            => $this->clean($row[1] ?? null),
                'department'            => $departmentName,
                'course'                => $this->clean($row[2] ?? null),
                'duration'              => $this->clean($row[3] ?? null),
                'eligibility'           => $this->clean($row[4] ?? null),
                'deleted'               => (int) ($row[6] ?? 0),
                'student_fees'          => $this->nullableInt($row[7] ?? null),
                'center_new_student_fees' => $this->nullableInt($row[8] ?? null),
                'center_old_student_fees' => $this->nullableInt($row[9] ?? null),
                'consultant_fees'       => $this->nullableInt($row[10] ?? null),
            ]);
            $courseImported++;
        }
        $this->info("Imported {$courseImported} course(s) into clg_skill_development_22_26.");

        $this->info('Done.');
        return 0;
    }

    /**
     * Parse the rows of a single "INSERT INTO ... VALUES (...),(...);" statement.
     * Returns an array of row arrays (raw string values, quotes kept for strings).
     */
    private function parseInsertRows(string $sql): array
    {
        if (!preg_match('/VALUES\s+(.*);/s', $sql, $m)) {
            return [];
        }
        $body = $m[1];
        $rows = [];
        $len = strlen($body);
        $i = 0;

        while ($i < $len) {
            while ($i < $len && (ctype_space($body[$i]) || $body[$i] === ',')) {
                $i++;
            }
            if ($i >= $len || $body[$i] !== '(') {
                break;
            }

            // Find the matching closing paren, respecting single-quoted strings.
            $j = $i + 1;
            $depth = 1;
            $inStr = false;
            while ($j < $len && $depth > 0) {
                $c = $body[$j];
                if ($inStr) {
                    if ($c === '\\' && $j + 1 < $len && ($body[$j + 1] === "'" || $body[$j + 1] === '\\')) {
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
            $rows[] = $this->splitTuple($tuple);
            $i = $j;
        }

        return $rows;
    }

    /** Split a tuple "a, b, 'c, d', NULL" into fields, respecting single-quoted strings. */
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

    private function nullableInt(?string $value): ?int
    {
        $clean = $this->clean($value);
        if ($clean === null || $clean === '') {
            return null;
        }
        return (int) $clean;
    }
}
