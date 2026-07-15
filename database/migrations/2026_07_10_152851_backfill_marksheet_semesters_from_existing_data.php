<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Backfill marksheet_semesters from existing marksheet_submits for institute students
        $existing = DB::table('marksheet_submits')
            ->whereNotNull('enrollment_no')
            ->whereNotNull('syllabus_year')
            ->select('enrollment_no', 'syllabus_year')
            ->distinct()
            ->get();

        foreach ($existing as $row) {
            $exists = DB::table('marksheet_semesters')
                ->where('enrollment_no', $row->enrollment_no)
                ->where('syllabus_year', $row->syllabus_year)
                ->exists();

            if (!$exists) {
                DB::table('marksheet_semesters')->insert([
                    'enrollment_no' => $row->enrollment_no,
                    'syllabus_year' => $row->syllabus_year,
                    'semester_label' => $row->syllabus_year,
                    'marksheet_status' => 'saved',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // If there are institute students with marks approved via old system, update accordingly
        $approvedMarks = DB::table('marksheet_submits')
            ->whereNotNull('exam_held_date')
            ->select('enrollment_no', 'syllabus_year')
            ->distinct()
            ->get();

        foreach ($approvedMarks as $am) {
            DB::table('marksheet_semesters')
                ->where('enrollment_no', $am->enrollment_no)
                ->where('syllabus_year', $am->syllabus_year)
                ->where('marksheet_status', 'saved')
                ->update(['marksheet_status' => 'approved']);
        }
    }

    public function down(): void
    {
        // No rollback
    }
};
