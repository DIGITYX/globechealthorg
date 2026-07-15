<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('old_marksheet_submits', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no');
            $table->string('student_name');
            $table->string('father_name');
            $table->string('course_name');
            $table->string('syllabus_year');
            $table->string('subject_name');
            $table->unsignedInteger('theory_max_marks')->nullable();
            $table->unsignedInteger('practical_max_marks')->nullable();
            $table->unsignedInteger('theory_marks')->nullable();
            $table->unsignedInteger('practical_marks')->nullable();
            $table->unsignedInteger('total_marks')->nullable();
            $table->string('result')->nullable();
            $table->string('grade')->nullable();
            $table->string('grade_point')->nullable();
            $table->date('exam_held_date')->nullable();
            $table->date('date_of_issue')->nullable();
            $table->date('main_dateofissue')->nullable();
            $table->date('main_examheld')->nullable();
            $table->string('serial_no')->nullable();
            $table->string('bar_code')->nullable();
            $table->unique(['enrollment_no', 'syllabus_year', 'subject_name'], 'old_ms_enroll_syllabus_subject_unique');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('old_marksheet_submits');
    }
};
