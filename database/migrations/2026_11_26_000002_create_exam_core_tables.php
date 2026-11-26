<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online Exam step 2: question bank and exam builder.
 *
 * Adapted from the supplied exam module (ZIP 9): same ideas (versioned
 * questions, maker-checker approval, pool rules, allotment), but every table
 * carries the exam_ prefix (this site already has an audit_logs table) and
 * students are identified by admission source + enrollment number, because
 * students live in seven tables. Existing tables are not touched.
 * Datetimes are stored in UTC.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_questions', function (Blueprint $t) {
            $t->id();
            $t->string('type', 20);                 // mcq_single | mcq_multi | true_false | short | long
            $t->string('course_name')->nullable()->index();
            $t->string('subject')->nullable();
            $t->string('topic')->nullable();
            $t->string('difficulty', 10)->default('medium'); // easy | medium | hard
            $t->decimal('marks', 6, 2)->default(1);
            $t->text('body');
            $t->text('explanation')->nullable();     // shown only after results are released
            $t->unsignedInteger('version')->default(1);
            $t->unsignedBigInteger('parent_id')->nullable()->index();
            $t->boolean('is_current')->default(true);
            $t->string('status', 12)->default('draft');      // draft | pending | approved | rejected | retired
            $t->text('review_note')->nullable();
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->string('reviewed_by_type', 10)->nullable();
            $t->unsignedBigInteger('reviewed_by')->nullable();
            $t->timestamp('reviewed_at')->nullable();
            $t->timestamps();
            $t->index(['is_current', 'status', 'course_name', 'topic', 'difficulty'], 'exam_q_pool_idx');
        });

        Schema::create('exam_question_options', function (Blueprint $t) {
            $t->id();
            $t->foreignId('question_id')->constrained('exam_questions')->cascadeOnDelete();
            $t->text('label');
            $t->boolean('is_correct')->default(false);  // never sent to a student's browser
            $t->unsignedSmallInteger('position')->default(0);
        });

        Schema::create('exam_exams', function (Blueprint $t) {
            $t->id();
            $t->string('code', 40)->unique();
            $t->string('title');
            $t->string('course_name')->index();
            $t->string('session')->nullable();
            $t->text('instructions')->nullable();
            $t->unsignedSmallInteger('duration_min');
            $t->dateTime('start_at');               // UTC
            $t->dateTime('end_at');                 // UTC
            $t->unsignedSmallInteger('late_entry_min')->default(10);
            $t->unsignedSmallInteger('login_open_before_min')->default(15);
            $t->decimal('pass_marks', 8, 2)->default(0);
            $t->decimal('negative_marking', 4, 2)->default(0);   // fraction of a question's marks
            $t->unsignedTinyInteger('max_overlap_pct')->default(30);
            $t->boolean('shuffle_options')->default(true);
            $t->boolean('require_webcam')->default(true);
            $t->string('status', 12)->default('draft');          // draft | published | cancelled | archived
            $t->dateTime('result_released_at')->nullable();
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->string('published_by_type', 10)->nullable();
            $t->unsignedBigInteger('published_by')->nullable();
            $t->dateTime('published_at')->nullable();
            $t->timestamps();
            $t->index(['status', 'start_at', 'end_at']);
        });

        Schema::create('exam_pool_rules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('exam_id')->constrained('exam_exams')->cascadeOnDelete();
            $t->string('type', 20)->nullable();
            $t->string('subject')->nullable();
            $t->string('topic')->nullable();
            $t->string('difficulty', 10)->nullable();
            $t->unsignedSmallInteger('pick_count');
        });

        Schema::create('exam_allocations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('exam_id')->constrained('exam_exams')->cascadeOnDelete();
            // Every filled field must match the student (AND); empty = any.
            $t->string('session')->nullable();
            $t->string('batch_month', 30)->nullable();
            $t->string('institute_name')->nullable();
            $t->string('student_source', 30)->nullable();
            $t->string('enrollment_no', 100)->nullable();
            $t->string('status', 12)->default('active');          // active | cancelled
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->timestamps();
            $t->index(['exam_id', 'status']);
        });

        Schema::create('exam_audit_logs', function (Blueprint $t) {
            $t->id();
            $t->string('actor_type', 10);
            $t->unsignedBigInteger('actor_id')->nullable();
            $t->string('action', 60);
            $t->string('subject', 80)->nullable();
            $t->json('meta')->nullable();
            $t->string('ip', 45)->nullable();
            $t->dateTime('created_at');
            $t->index(['action', 'created_at']);
        });
    }

    public function down(): void
    {
        foreach (['exam_audit_logs', 'exam_allocations', 'exam_pool_rules', 'exam_exams', 'exam_question_options', 'exam_questions'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
