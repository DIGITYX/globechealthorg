<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online Exam step 4: written-answer evaluation (maker-checker) and result release.
 * Examiners see scripts without student names; a different person approves
 * every mark; every change is kept in exam_evaluation_history.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_examiners', function (Blueprint $t) {
            $t->id();
            $t->foreignId('exam_id')->constrained('exam_exams')->cascadeOnDelete();
            $t->unsignedBigInteger('staff_id');
            $t->timestamps();
            $t->unique(['exam_id', 'staff_id']);
        });

        Schema::create('exam_answer_evaluations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $t->unsignedBigInteger('question_id');
            $t->decimal('marks', 6, 2);
            $t->text('feedback')->nullable();
            $t->string('status', 10)->default('draft');      // draft | submitted | approved | returned
            $t->text('review_note')->nullable();
            $t->string('examiner_type', 10);
            $t->unsignedBigInteger('examiner_id');
            $t->string('approved_by_type', 10)->nullable();
            $t->unsignedBigInteger('approved_by')->nullable();
            $t->dateTime('approved_at')->nullable();
            $t->timestamps();
            $t->unique(['attempt_id', 'question_id']);
            $t->index('status');
        });

        Schema::create('exam_evaluation_history', function (Blueprint $t) {
            $t->id();
            $t->foreignId('evaluation_id')->constrained('exam_answer_evaluations')->cascadeOnDelete();
            $t->decimal('old_marks', 6, 2)->nullable();
            $t->decimal('new_marks', 6, 2)->nullable();
            $t->string('action', 20);
            $t->string('actor_type', 10);
            $t->unsignedBigInteger('actor_id');
            $t->text('note')->nullable();
            $t->dateTime('created_at');
        });
    }

    public function down(): void
    {
        foreach (['exam_evaluation_history', 'exam_answer_evaluations', 'exam_examiners'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
