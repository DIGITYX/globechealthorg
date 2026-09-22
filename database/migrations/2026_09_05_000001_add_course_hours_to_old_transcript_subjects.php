<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('old_transcript_subjects', function (Blueprint $table) {
            // Course hours from the old-student syllabus (clg_subject_old),
            // frozen at transcript approval — the ceiling the institute's
            // entered attendance hours may never exceed.
            $table->integer('course_theory_hours')->nullable()->after('practical_hours');
            $table->integer('course_practical_hours')->nullable()->after('course_theory_hours');
        });
    }

    public function down(): void
    {
        Schema::table('old_transcript_subjects', function (Blueprint $table) {
            $table->dropColumn(['course_theory_hours', 'course_practical_hours']);
        });
    }
};
