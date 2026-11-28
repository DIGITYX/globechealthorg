<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Classroom attendance register: one row per class held (course, session,
 * batch, centre, subject, date) and one mark per student.
 * P present, L late (counts as present), A absent, E excused (not counted).
 * Online classes keep their own attendance; reports combine both.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('att_sessions', function (Blueprint $t) {
            $t->id();
            $t->string('course_name')->index();
            $t->string('session', 60)->nullable();
            $t->string('batch_month', 20)->nullable();
            $t->string('institute_name')->nullable()->index();
            $t->string('subject', 150)->nullable();
            $t->date('held_on')->index();
            $t->string('period', 40)->nullable();
            $t->string('topic', 250)->nullable();
            $t->string('taken_by_type', 10);
            $t->unsignedBigInteger('taken_by');
            $t->string('taken_by_name')->nullable();
            $t->unsignedSmallInteger('present')->default(0);
            $t->unsignedSmallInteger('total')->default(0);
            $t->timestamps();
        });
        Schema::create('att_marks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('att_session_id')->constrained('att_sessions')->cascadeOnDelete();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->string('student_name')->nullable();
            $t->char('status', 1);
            $t->string('note', 190)->nullable();
            $t->unique(['att_session_id', 'student_source', 'enrollment_no'], 'att_marks_unique');
            $t->index(['student_source', 'enrollment_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('att_marks');
        Schema::dropIfExists('att_sessions');
    }
};
