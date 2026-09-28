<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Center fees for 22-26 must be unique per (department, course, DURATION) —
     * several courses share a name across durations (e.g. "Diploma in Optometry"
     * exists as 1 Year AND 2 Years with different course ids). Previously the
     * fee table only keyed on course name (unique_226_dept_course_fee), so
     * editing one duration's fees silently changed the other.
     */
    public function up(): void
    {
        // 1) Drop the old name-only unique index (prevents per-duration rows).
        // Idempotent: the index may already be gone from an earlier partial run.
        $indexes = collect(DB::select('SHOW INDEX FROM old_center_fees_22_26'))->pluck('Key_name')->unique();
        if ($indexes->contains('unique_226_dept_course_fee')) {
            Schema::table('old_center_fees_22_26', function (Blueprint $table) {
                $table->dropUnique('unique_226_dept_course_fee');
            });
        }

        // 2) Add duration column (skip if a partial run already added it)
        if (!Schema::hasColumn('old_center_fees_22_26', 'duration')) {
            Schema::table('old_center_fees_22_26', function (Blueprint $table) {
                $table->string('duration')->nullable()->after('course');
            });
        }

        // 3) Backfill ONLY still-NULL rows whose course has exactly one duration
        //    (idempotent — never resets durations already assigned)
        $durations = DB::table('clg_skill_development_22_26')
            ->where('deleted', 0)
            ->get(['course', 'duration'])
            ->groupBy('course')
            ->map(fn ($g) => $g->pluck('duration')->filter()->unique()->values());
        foreach (DB::table('old_center_fees_22_26')->whereNull('duration')->get() as $row) {
            $d = $durations[$row->course] ?? collect();
            if ($d->count() === 1) {
                DB::table('old_center_fees_22_26')->where('id', $row->id)->update(['duration' => $d->first()]);
            }
        }

        // 4) Deduplicate rows sharing (department, course, duration) — earlier
        //    partial runs may have created copies. Keep the earliest row.
        $dupeGroups = DB::table('old_center_fees_22_26')
            ->select('department', 'course', 'duration', DB::raw('MIN(id) as keep_id'))
            ->groupBy('department', 'course', 'duration')
            ->havingRaw('COUNT(*) > 1')
            ->get();
        foreach ($dupeGroups as $g) {
            DB::table('old_center_fees_22_26')
                ->where('department', $g->department)
                ->where('course', $g->course)
                ->where('duration', $g->duration)
                ->where('id', '!=', $g->keep_id)
                ->delete();
        }

        // 5) Split rows whose course name maps to multiple durations (the bug):
        //    the row keeps the FIRST duration; one copy per remaining duration is
        //    inserted ONLY if that combination does not already exist.
        foreach (DB::table('old_center_fees_22_26')->whereNull('duration')->get() as $row) {
            $d = $durations[$row->course] ?? collect();
            if ($d->isEmpty()) {
                DB::table('old_center_fees_22_26')->where('id', $row->id)->update(['duration' => '']);
                continue;
            }
            $original = $d->first();
            DB::table('old_center_fees_22_26')->where('id', $row->id)->update(['duration' => $original]);
            foreach ($d->skip(1) as $durationValue) {
                $exists = DB::table('old_center_fees_22_26')
                    ->where('department', $row->department)
                    ->where('course', $row->course)
                    ->where('duration', $durationValue)
                    ->exists();
                if (!$exists) {
                    DB::table('old_center_fees_22_26')->insert([
                        'department'     => $row->department,
                        'course'         => $row->course,
                        'duration'       => $durationValue,
                        'old_fee1'       => $row->old_fee1,
                        'old_fee2'       => $row->old_fee2,
                        'old_fee3'       => $row->old_fee3,
                        'new_fee'        => $row->new_fee,
                        'consultant_fee' => $row->consultant_fee,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }
            }
        }

        // 6) New unique index per department + course + duration ('' = not in course table)
        $indexes = collect(DB::select('SHOW INDEX FROM old_center_fees_22_26'))->pluck('Key_name')->unique();
        if (!$indexes->contains('ocf226_dept_course_duration_unique')) {
            Schema::table('old_center_fees_22_26', function (Blueprint $table) {
                $table->unique(['department', 'course', 'duration'], 'ocf226_dept_course_duration_unique');
            });
        }

        // 6) Student 22-26 tables: store the chosen duration at admission time
        if (!Schema::hasColumn('oldstudents_fromnew_institute_22_26', 'old_duration')) {
            Schema::table('oldstudents_fromnew_institute_22_26', function (Blueprint $table) {
                $table->string('old_duration')->nullable()->after('old_course');
            });
        }
        if (!Schema::hasColumn('oldstudents_fromnew_22_26', 'old_duration')) {
            Schema::table('oldstudents_fromnew_22_26', function (Blueprint $table) {
                $table->string('old_duration')->nullable()->after('old_course');
            });
        }

        // 7) Backfill student rows from the course table (name → single duration
        //    only; duplicated names stay NULL and resolve by name as before)
        $allDurations = DB::table('clg_skill_development_22_26')->where('deleted', 0)->pluck('duration', 'course');
        foreach (['oldstudents_fromnew_institute_22_26', 'oldstudents_fromnew_22_26'] as $tableName) {
            $students = DB::table($tableName)->whereNull('old_duration')->get(['id', 'old_course']);
            foreach ($students as $s) {
                $duration = $allDurations[$s->old_course] ?? null;
                if ($duration) {
                    DB::table($tableName)->where('id', $s->id)->update(['old_duration' => $duration]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('oldstudents_fromnew_22_26', function (Blueprint $table) {
            $table->dropColumn('old_duration');
        });
        Schema::table('oldstudents_fromnew_institute_22_26', function (Blueprint $table) {
            $table->dropColumn('old_duration');
        });
        Schema::table('old_center_fees_22_26', function (Blueprint $table) {
            $table->dropUnique('ocf226_dept_course_duration_unique');
            $table->dropColumn('duration');
            $table->unique(['department', 'course'], 'unique_226_dept_course_fee');
        });
    }
};
