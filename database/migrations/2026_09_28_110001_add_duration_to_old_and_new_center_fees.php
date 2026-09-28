<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same fix as the 22-26 module: center fees must be unique per
     * (department, course, DURATION). "Certificate in Emergency Medical
     * Technician" etc. exist as 1 Year and 6 Months rows with different course
     * ids — previously old_center_fees / center_fees keyed on course name only,
     * so editing one duration's fee silently changed the other.
     */
    public function up(): void
    {
        // ── old_center_fees ─────────────────────────────────────────────
        $indexes = collect(DB::select('SHOW INDEX FROM old_center_fees'))->pluck('Key_name')->unique();
        if ($indexes->contains('unique_old_dept_course_fee')) {
            Schema::table('old_center_fees', function (Blueprint $table) {
                $table->dropUnique('unique_old_dept_course_fee');
            });
        }
        if (!Schema::hasColumn('old_center_fees', 'duration')) {
            Schema::table('old_center_fees', function (Blueprint $table) {
                $table->string('duration')->nullable()->after('course');
            });
        }

        // ── center_fees ────────────────────────────────────────────────
        $indexesCf = collect(DB::select('SHOW INDEX FROM center_fees'))->pluck('Key_name')->unique();
        if ($indexesCf->contains('unique_dept_course_fee')) {
            Schema::table('center_fees', function (Blueprint $table) {
                $table->dropUnique('unique_dept_course_fee');
            });
        }
        if (!Schema::hasColumn('center_fees', 'duration')) {
            Schema::table('center_fees', function (Blueprint $table) {
                $table->string('duration')->nullable()->after('course');
            });
        }

        // Backfill: set duration when the course name maps to exactly one duration
        $oldDurations = DB::table('clg_skill_development')->where('deleted', 0)
            ->get(['course', 'duration'])->groupBy('course')
            ->map(fn ($g) => $g->pluck('duration')->filter()->unique()->values());
        $newDurations = DB::table('create_courses')
            ->get(['academic_course_name', 'choose_duration'])->groupBy('academic_course_name')
            ->map(fn ($g) => $g->pluck('choose_duration')->filter()->unique()->values());

        foreach (DB::table('old_center_fees')->whereNull('duration')->get() as $row) {
            $d = $oldDurations[$row->course] ?? collect();
            if ($d->count() === 1) {
                DB::table('old_center_fees')->where('id', $row->id)->update(['duration' => $d->first()]);
            }
        }
        foreach (DB::table('center_fees')->whereNull('duration')->get() as $row) {
            $d = $newDurations[$row->course] ?? collect();
            if ($d->count() === 1) {
                DB::table('center_fees')->where('id', $row->id)->update(['duration' => $d->first()]);
            }
        }

        // Deduplicate (earlier partial runs / same name+duration) — keep earliest
        foreach ([
            ['table' => 'old_center_fees', 'cols' => ['department', 'course', 'duration']],
            ['table' => 'center_fees', 'cols' => ['department', 'course', 'duration']],
        ] as $cfg) {
            $dupeGroups = DB::table($cfg['table'])
                ->select(array_merge($cfg['cols'], [DB::raw('MIN(id) as keep_id')]))
                ->groupBy($cfg['cols'])
                ->havingRaw('COUNT(*) > 1')
                ->get();
            foreach ($dupeGroups as $g) {
                $q = DB::table($cfg['table'])->where('id', '!=', $g->keep_id);
                foreach ($cfg['cols'] as $col) {
                    $q->where($col, $g->{$col});
                }
                $q->delete();
            }
        }

        // Split: rows whose course name maps to multiple durations keep the first
        // duration; a copy per remaining duration is inserted only if missing.
        foreach (DB::table('old_center_fees')->whereNull('duration')->get() as $row) {
            $d = $oldDurations[$row->course] ?? collect();
            if ($d->isEmpty()) {
                DB::table('old_center_fees')->where('id', $row->id)->update(['duration' => '']);
                continue;
            }
            DB::table('old_center_fees')->where('id', $row->id)->update(['duration' => $d->first()]);
            foreach ($d->skip(1) as $durationValue) {
                $exists = DB::table('old_center_fees')
                    ->where('department', $row->department)->where('course', $row->course)
                    ->where('duration', $durationValue)->exists();
                if (!$exists) {
                    DB::table('old_center_fees')->insert([
                        'department'     => $row->department,
                        'course'         => $row->course,
                        'duration'       => $durationValue,
                        'old_fee1'       => $row->old_fee1,
                        'old_fee2'       => $row->old_fee2,
                        'old_fee3'       => $row->old_fee3,
                        'consultant_fee' => $row->consultant_fee,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }
            }
        }
        foreach (DB::table('center_fees')->whereNull('duration')->get() as $row) {
            $d = $newDurations[$row->course] ?? collect();
            if ($d->isEmpty()) {
                DB::table('center_fees')->where('id', $row->id)->update(['duration' => '']);
                continue;
            }
            DB::table('center_fees')->where('id', $row->id)->update(['duration' => $d->first()]);
            foreach ($d->skip(1) as $durationValue) {
                $exists = DB::table('center_fees')
                    ->where('department', $row->department)->where('course', $row->course)
                    ->where('duration', $durationValue)->exists();
                if (!$exists) {
                    DB::table('center_fees')->insert([
                        'department'     => $row->department,
                        'course'         => $row->course,
                        'duration'       => $durationValue,
                        'center_fee1'    => $row->center_fee1,
                        'center_fee2'    => $row->center_fee2,
                        'center_fee3'    => $row->center_fee3,
                        'old_fee'        => $row->old_fee,
                        'consultant_fee' => $row->consultant_fee,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }
            }
        }

        // Composite unique indexes
        if (!collect(DB::select('SHOW INDEX FROM old_center_fees'))->pluck('Key_name')->contains('ocf_dept_course_duration_unique')) {
            Schema::table('old_center_fees', function (Blueprint $table) {
                $table->unique(['department', 'course', 'duration'], 'ocf_dept_course_duration_unique');
            });
        }
        if (!collect(DB::select('SHOW INDEX FROM center_fees'))->pluck('Key_name')->contains('cf_dept_course_duration_unique')) {
            Schema::table('center_fees', function (Blueprint $table) {
                $table->unique(['department', 'course', 'duration'], 'cf_dept_course_duration_unique');
            });
        }

        // Student tables: store the duration chosen at admission time
        foreach ([
            'oldstudents_fromnew_institute_22_26' => null, // already has old_duration from the 22-26 fix
        ] as $_) {
        }
        if (Schema::hasColumn('oldstudents_fromnew_institute', 'old_course') && !Schema::hasColumn('oldstudents_fromnew_institute', 'old_duration')) {
            Schema::table('oldstudents_fromnew_institute', function (Blueprint $table) {
                $table->string('old_duration')->nullable()->after('old_course');
            });
        }
        if (Schema::hasTable('oldstudents_fromnew') && !Schema::hasColumn('oldstudents_fromnew', 'old_duration')) {
            Schema::table('oldstudents_fromnew', function (Blueprint $table) {
                $table->string('old_duration')->nullable()->after('old_course');
            });
        }
        if (Schema::hasColumn('institutestudentpersonaldetails', 'applicant_course') && !Schema::hasColumn('institutestudentpersonaldetails', 'applicant_course_duration')) {
            Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
                $table->string('applicant_course_duration')->nullable()->after('applicant_course');
            });
        }
        if (Schema::hasColumn('studentpersonaldetails', 'applicant_course') && !Schema::hasColumn('studentpersonaldetails', 'applicant_course_duration')) {
            Schema::table('studentpersonaldetails', function (Blueprint $table) {
                $table->string('applicant_course_duration')->nullable()->after('applicant_course');
            });
        }

        // Backfill student durations (only when the name maps to a single duration)
        $oldStudentTables = ['oldstudents_fromnew_institute', 'oldstudents_fromnew'];
        foreach ($oldStudentTables as $tableName) {
            if (!Schema::hasColumn($tableName, 'old_duration')) {
                continue;
            }
            foreach (DB::table($tableName)->whereNull('old_duration')->get(['id', 'old_course']) as $s) {
                $d = $oldDurations[$s->old_course] ?? collect();
                if ($d->count() === 1) {
                    DB::table($tableName)->where('id', $s->id)->update(['old_duration' => $d->first()]);
                }
            }
        }
        foreach (['institutestudentpersonaldetails', 'studentpersonaldetails'] as $tableName) {
            if (!Schema::hasColumn($tableName, 'applicant_course_duration')) {
                continue;
            }
            foreach (DB::table($tableName)->whereNull('applicant_course_duration')->get(['id', 'applicant_course']) as $s) {
                $d = $newDurations[$s->applicant_course] ?? collect();
                if ($d->count() === 1) {
                    DB::table($tableName)->where('id', $s->id)->update(['applicant_course_duration' => $d->first()]);
                }
            }
        }
    }

    public function down(): void
    {
        foreach (['studentpersonaldetails', 'institutestudentpersonaldetails'] as $t) {
            if (Schema::hasColumn($t, 'applicant_course_duration')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->dropColumn('applicant_course_duration');
                });
            }
        }
        foreach (['oldstudents_fromnew', 'oldstudents_fromnew_institute'] as $t) {
            if (Schema::hasColumn($t, 'old_duration')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->dropColumn('old_duration');
                });
            }
        }
        Schema::table('center_fees', function (Blueprint $table) {
            $table->dropUnique('cf_dept_course_duration_unique');
            $table->dropColumn('duration');
            $table->unique(['department', 'course'], 'unique_dept_course_fee');
        });
        Schema::table('old_center_fees', function (Blueprint $table) {
            $table->dropUnique('ocf_dept_course_duration_unique');
            $table->dropColumn('duration');
            $table->unique(['department', 'course'], 'unique_old_dept_course_fee');
        });
    }
};
