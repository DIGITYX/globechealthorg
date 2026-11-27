<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * LMS core: a learning course for a course in the course master, made of
 * modules (scaffolded from the syllabus subjects) and lessons (YouTube video,
 * PDF, text or link), with each student's progress.
 *
 * institute_id is null for head-office content; a centre's own content will
 * carry its id (centre subscriptions, a later step).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lms_courses', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('institute_id')->nullable()->index();
            $t->string('course_name')->index();          // create_courses.academic_course_name
            $t->string('title');
            $t->text('summary')->nullable();
            $t->string('status', 12)->default('draft');   // draft | published
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->timestamps();
            $t->unique(['institute_id', 'course_name']);
        });

        Schema::create('lms_modules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lms_course_id')->constrained('lms_courses')->cascadeOnDelete();
            $t->string('title');
            $t->string('term', 60)->nullable();
            $t->string('subject_code', 40)->nullable();
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
            $t->index(['lms_course_id', 'position']);
        });

        Schema::create('lms_lessons', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lms_module_id')->constrained('lms_modules')->cascadeOnDelete();
            $t->string('title');
            $t->string('type', 10);                       // video | pdf | text | link
            $t->string('youtube_id', 20)->nullable();
            $t->string('file_path')->nullable();          // private disk (PDF)
            $t->string('url', 500)->nullable();
            $t->longText('body')->nullable();
            $t->unsignedSmallInteger('duration_min')->nullable();
            $t->unsignedSmallInteger('position')->default(0);
            $t->boolean('is_published')->default(true);
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->timestamps();
            $t->index(['lms_module_id', 'position']);
        });

        Schema::create('lms_progress', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lms_lesson_id')->constrained('lms_lessons')->cascadeOnDelete();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->dateTime('first_opened_at');
            $t->dateTime('last_opened_at');
            $t->dateTime('completed_at')->nullable();
            $t->unique(['lms_lesson_id', 'student_source', 'enrollment_no'], 'lms_progress_unique');
            $t->index(['student_source', 'enrollment_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lms_progress');
        Schema::dropIfExists('lms_lessons');
        Schema::dropIfExists('lms_modules');
        Schema::dropIfExists('lms_courses');
    }
};
