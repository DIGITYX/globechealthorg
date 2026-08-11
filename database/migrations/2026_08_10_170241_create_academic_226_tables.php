<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the 22-26 academic tables, mirroring the academics-old tables
     * (clg_department_old, clg_skill_development, session_old,
     * batch_schedule_old, occupied_old, exam_held_old, old_center_fees,
     * clg_subject_old) but with names ending in _22_26.
     */
    public function up(): void
    {
        // ── Departments (mirror clg_department_old) ──
        Schema::create('clg_department_22_26', function (Blueprint $table) {
            $table->integer('status')->default(0);
            $table->tinyInteger('is_visible')->default(1);
            $table->integer('deleted')->default(0);
            $table->integer('id', true);
            $table->timestamp('created_at')->useCurrent();
            $table->string('department')->nullable();
            $table->text('department_content')->nullable();
        });

        // ── Courses / Skill development (mirror clg_skill_development, no certification_body) ──
        Schema::create('clg_skill_development_22_26', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('short_name', 255);
            $table->string('department', 255)->nullable();
            $table->text('course');
            $table->text('duration');
            $table->text('eligibility');
            $table->integer('deleted')->default(0);
            $table->integer('student_fees')->nullable();
            $table->integer('center_new_student_fees')->nullable();
            $table->integer('center_old_student_fees')->nullable();
            $table->integer('consultant_fees')->nullable();
        });

        // ── Sessions (mirror session_old) ──
        Schema::create('session_22_26', function (Blueprint $table) {
            $table->id();
            $table->string('session_name')->unique();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status')->default('active');
            $table->boolean('is_current')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        // ── Batch schedule (mirror batch_schedule_old) ──
        Schema::create('batch_schedule_22_26', function (Blueprint $table) {
            $table->id();
            $table->string('department')->nullable();
            $table->string('course')->nullable();
            $table->string('session')->nullable();
            $table->string('batch_month')->nullable();
            $table->string('status')->default('active');
            $table->timestamp('created_at')->useCurrent();
        });

        // ── Occupied / seat config (mirror occupied_old + year) ──
        Schema::create('occupied_22_26', function (Blueprint $table) {
            $table->id();
            $table->string('department')->nullable();
            $table->string('course')->nullable();
            $table->string('session')->nullable();
            $table->string('year', 10)->nullable();
            $table->string('month')->nullable();
            $table->integer('total_seats')->default(0);
            $table->integer('filled_seats')->default(0);
            $table->string('status')->default('active');
            $table->timestamp('created_at')->useCurrent();
        });

        // ── Exam held (mirror exam_held_old) ──
        Schema::create('exam_held_22_26', function (Blueprint $table) {
            $table->id();
            $table->string('department')->nullable();
            $table->string('course')->nullable();
            $table->string('session')->nullable();
            $table->string('year')->nullable();
            $table->string('semester')->nullable();
            $table->string('batch')->nullable();
            $table->string('exam_held')->nullable();
            $table->date('date_of_publication')->nullable();
            $table->date('date_of_issue')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // ── Old center fees (mirror old_center_fees) ──
        Schema::create('old_center_fees_22_26', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->decimal('old_fee1', 10, 2)->unsigned()->default(0);
            $table->decimal('old_fee2', 10, 2)->unsigned()->default(0);
            $table->decimal('old_fee3', 10, 2)->unsigned()->default(0);
            $table->decimal('consultant_fee', 10, 2)->unsigned()->default(0);
            $table->timestamps();

            $table->unique(['department', 'course'], 'unique_226_dept_course_fee');
        });

        // ── Subjects (mirror clg_subject_old) ──
        Schema::create('clg_subject_22_26', function (Blueprint $table) {
            $table->integer('status')->default(0);
            $table->integer('deleted')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->string('subject', 225)->nullable();
            $table->string('subject_code', 255)->nullable();
            $table->text('topic')->nullable();
            $table->string('courseName', 255)->nullable();
            $table->integer('id', true);
            $table->string('department', 225)->nullable();
            $table->string('duration', 225)->nullable();
            $table->string('term', 225)->nullable();
            $table->integer('theory_maximum_marks')->nullable();
            $table->integer('practical_maximum_marks')->nullable();
            $table->string('course', 225)->nullable();
            $table->string('years', 225)->nullable();
            $table->integer('theory_maximum_hours')->nullable();
            $table->integer('practical_maximum_hours')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clg_subject_22_26');
        Schema::dropIfExists('old_center_fees_22_26');
        Schema::dropIfExists('exam_held_22_26');
        Schema::dropIfExists('occupied_22_26');
        Schema::dropIfExists('batch_schedule_22_26');
        Schema::dropIfExists('session_22_26');
        Schema::dropIfExists('clg_skill_development_22_26');
        Schema::dropIfExists('clg_department_22_26');
    }
};
