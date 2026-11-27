<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * LMS assignments: the lesson holds the instructions, due time and full
 * marks; each student has one submission (text and/or a private file) that a
 * teacher marks or returns for rework.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lms_lessons', function (Blueprint $t) {
            $t->dateTime('due_at')->nullable()->after('quiz_pass_pct');          // UTC
            $t->unsignedSmallInteger('max_marks')->nullable()->after('due_at');
        });

        Schema::create('lms_submissions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lms_lesson_id')->constrained('lms_lessons')->cascadeOnDelete();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->string('student_name')->nullable();
            $t->text('answer')->nullable();
            $t->string('file_path')->nullable();       // private disk
            $t->string('file_name')->nullable();
            $t->dateTime('submitted_at');
            $t->boolean('is_late')->default(false);
            $t->unsignedSmallInteger('times_submitted')->default(1);
            $t->string('status', 12)->default('submitted');   // submitted | graded | returned
            $t->decimal('marks', 6, 2)->nullable();
            $t->text('feedback')->nullable();
            $t->string('graded_by_type', 10)->nullable();
            $t->unsignedBigInteger('graded_by')->nullable();
            $t->dateTime('graded_at')->nullable();
            $t->timestamps();
            $t->unique(['lms_lesson_id', 'student_source', 'enrollment_no'], 'lms_submission_student');
            $t->index(['lms_lesson_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lms_submissions');
        Schema::table('lms_lessons', function (Blueprint $t) {
            $t->dropColumn(['due_at', 'max_marks']);
        });
    }
};
