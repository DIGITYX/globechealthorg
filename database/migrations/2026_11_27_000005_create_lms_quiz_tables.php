<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * LMS practice quizzes. Their questions are written in the LMS and are kept
 * apart from the Online Exam question bank, so practice never reveals exam
 * questions or answers.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lms_lessons', function (Blueprint $t) {
            $t->unsignedTinyInteger('quiz_pass_pct')->nullable()->after('duration_min');
        });

        Schema::create('lms_quiz_questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lms_lesson_id')->constrained('lms_lessons')->cascadeOnDelete();
            $t->text('question');
            $t->json('options');                 // ["option A", "option B", ...]
            $t->json('correct');                 // [0] or [0, 2]: indexes into options
            $t->text('explanation')->nullable();
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('lms_quiz_attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lms_lesson_id')->constrained('lms_lessons')->cascadeOnDelete();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->unsignedSmallInteger('score');
            $t->unsignedSmallInteger('total');
            $t->unsignedTinyInteger('pct');
            $t->boolean('passed');
            $t->json('answers');
            $t->dateTime('created_at');
            $t->index(['lms_lesson_id', 'student_source', 'enrollment_no'], 'lms_quiz_attempt_student');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lms_quiz_attempts');
        Schema::dropIfExists('lms_quiz_questions');
        Schema::table('lms_lessons', function (Blueprint $t) {
            $t->dropColumn('quiz_pass_pct');
        });
    }
};
