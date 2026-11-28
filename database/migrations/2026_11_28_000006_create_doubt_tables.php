<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Doubt clearance: a student asks a question (text + optional photo/PDF),
 * a teacher answers in a thread, the student marks it solved.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doubts', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('institute_id')->nullable()->index();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->string('student_name')->nullable();
            $t->string('course_name')->nullable()->index();
            $t->string('centre_name')->nullable();
            $t->string('subject', 150)->nullable();
            $t->string('title', 200);
            $t->string('status', 10)->default('open')->index();   // open, answered, solved
            $t->unsignedBigInteger('assigned_staff_id')->nullable()->index();
            $t->unsignedSmallInteger('replies')->default(0);
            $t->dateTime('last_activity_at')->nullable();
            $t->dateTime('solved_at')->nullable();
            $t->timestamps();
            $t->index(['student_source', 'enrollment_no']);
        });
        Schema::create('doubt_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('doubt_id')->constrained('doubts')->cascadeOnDelete();
            $t->string('author_type', 10);   // student, staff, admin
            $t->unsignedBigInteger('author_id')->nullable();
            $t->string('author_name')->nullable();
            $t->text('body');
            $t->string('file_path')->nullable();
            $t->string('file_name')->nullable();
            $t->dateTime('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doubt_messages');
        Schema::dropIfExists('doubts');
    }
};
