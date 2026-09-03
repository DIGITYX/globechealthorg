<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('old_transcripts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id');
            $table->string('institute_name');
            $table->string('enrollment_no');
            $table->string('student_name');
            $table->string('course');
            $table->string('department')->nullable();
            $table->enum('status', ['request', 'pending', 'submitted', 'approved', 'rejected'])
                ->default('request');
            $table->string('transcript_no')->nullable();
            $table->date('issue_date')->nullable();
            $table->decimal('amount', 10, 2)->unsigned()->nullable();
            $table->unsignedBigInteger('wallet_txn_id')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('request_approved_at')->nullable();
            $table->timestamp('hours_submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['institute_id', 'status']);
            $table->index(['enrollment_no', 'status']);
        });

        Schema::create('old_transcript_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('old_transcript_id');
            $table->string('syllabus_year');
            $table->string('subject_code')->nullable();
            $table->string('subject_name');
            $table->integer('theory_max_marks')->nullable();
            $table->integer('practical_max_marks')->nullable();
            $table->integer('theory_marks')->nullable();
            $table->integer('practical_marks')->nullable();
            $table->string('grade')->nullable();
            $table->integer('theory_hours')->nullable();
            $table->integer('practical_hours')->nullable();
            $table->timestamps();

            $table->foreign('old_transcript_id')
                ->references('id')
                ->on('old_transcripts')
                ->onDelete('cascade');
            $table->index('old_transcript_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('old_transcript_subjects');
        Schema::dropIfExists('old_transcripts');
    }
};
