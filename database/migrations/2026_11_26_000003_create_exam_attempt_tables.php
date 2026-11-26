<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online Exam step 3: a student's attempt.
 * The paper is frozen into exam_attempt_questions when the attempt starts
 * (question text and option labels copied), so later question changes never
 * alter a paper already given. Correct answers stay in exam_question_options
 * and are read only by the server when scoring. Datetimes are UTC.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('exam_id')->constrained('exam_exams');
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->string('student_name')->nullable();
            $t->unsignedTinyInteger('attempt_no')->default(1);
            $t->string('status', 12)->default('in_progress');    // in_progress | submitted | expired
            $t->dateTime('started_at');
            $t->dateTime('deadline_at');
            $t->dateTime('submitted_at')->nullable();
            $t->dateTime('last_seen_at')->nullable();
            $t->string('session_token', 64)->nullable();
            $t->string('ip', 45)->nullable();
            $t->decimal('overlap_pct', 5, 1)->nullable();
            $t->decimal('mcq_score', 8, 2)->nullable();
            $t->unsignedSmallInteger('correct_count')->default(0);
            $t->unsignedSmallInteger('incorrect_count')->default(0);
            $t->unsignedSmallInteger('unanswered_count')->default(0);
            $t->unsignedSmallInteger('desc_pending')->default(0);
            $t->decimal('final_score', 8, 2)->nullable();
            $t->timestamps();
            $t->unique(['exam_id', 'student_source', 'enrollment_no', 'attempt_no'], 'exam_attempt_student_unique');
            $t->index(['status', 'deadline_at']);
        });

        Schema::create('exam_attempt_questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $t->unsignedBigInteger('question_id');
            $t->unsignedInteger('question_version');
            $t->unsignedSmallInteger('position');
            $t->string('type', 20);
            $t->decimal('marks', 6, 2);
            $t->text('body');                       // frozen copy
            $t->json('options')->nullable();        // frozen [{id,label}] in this student's order, no answers
            $t->unique(['attempt_id', 'question_id']);
            $t->index(['attempt_id', 'position']);
        });

        Schema::create('exam_attempt_answers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $t->unsignedBigInteger('question_id');
            $t->json('answer')->nullable();          // option ids, or {text: "..."} for written answers
            $t->boolean('flagged')->default(false);  // "mark for review"
            $t->unsignedBigInteger('revision')->default(0);
            $t->dateTime('saved_at');
            $t->unique(['attempt_id', 'question_id']);
        });

        Schema::create('exam_proctor_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $t->string('type', 32);
            $t->string('severity', 6)->default('low');
            $t->json('meta')->nullable();
            $t->dateTime('created_at');
            $t->index(['attempt_id', 'type']);
        });
    }

    public function down(): void
    {
        foreach (['exam_proctor_events', 'exam_attempt_answers', 'exam_attempt_questions', 'exam_attempts'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
