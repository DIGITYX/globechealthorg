<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online exam re-evaluation (additive).
 * A student asks for chosen written answers to be checked again after the result
 * is out. A manager assigns a second examiner, who marks without seeing the first
 * marks; a third person approves, and only then are the marks replaced.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_reevaluations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attempt_id')->unique()->constrained('exam_attempts')->cascadeOnDelete();
            $t->unsignedBigInteger('exam_id')->index();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->string('student_name')->nullable();
            $t->text('reason');
            $t->string('status', 12)->default('requested')->index();   // requested, assigned, submitted, done, rejected
            $t->string('examiner_type', 10)->nullable();
            $t->unsignedBigInteger('examiner_id')->nullable()->index();
            $t->decimal('old_score', 8, 2)->nullable();
            $t->decimal('new_score', 8, 2)->nullable();
            $t->text('decision_note')->nullable();
            $t->string('decided_by_type', 10)->nullable();
            $t->unsignedBigInteger('decided_by')->nullable();
            $t->dateTime('decided_at')->nullable();
            $t->timestamps();
            $t->index(['student_source', 'enrollment_no']);
        });
        Schema::create('exam_reevaluation_marks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('reevaluation_id')->constrained('exam_reevaluations')->cascadeOnDelete();
            $t->unsignedBigInteger('question_id');
            $t->decimal('old_marks', 6, 2);
            $t->decimal('new_marks', 6, 2)->nullable();
            $t->text('feedback')->nullable();
            $t->unique(['reevaluation_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_reevaluation_marks');
        Schema::dropIfExists('exam_reevaluations');
    }
};
