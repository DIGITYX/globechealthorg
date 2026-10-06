<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Subject-wise attendance records — the attendance twin of `old_transcripts`.
 *
 * It deliberately mirrors the transcript lifecycle so the two panels behave
 * identically: the institute raises a request, admin approves it (which debits
 * the wallet and freezes the subject rows), the institute enters the hours it
 * actually conducted per subject, then sends it back for final approval.
 *
 * Only 22-26 and new students are in scope for now; `section` keeps the door
 * open for the old cohort without a second table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->enum('section', ['22_26', 'new'])->default('22_26')->index();

            $table->unsignedBigInteger('institute_id');
            $table->foreign('institute_id')
                ->references('id')
                ->on('add_institute')
                ->onDelete('cascade');
            $table->string('institute_name')->nullable();

            $table->string('enrollment_no')->index();
            $table->string('student_name')->nullable();
            $table->string('course')->nullable();
            $table->string('department')->nullable();

            // request → pending (institute enters hours) → submitted → approved,
            // with rejected used when admin turns the request down outright.
            $table->enum('status', [
                'request',
                'pending',
                'submitted',
                'approved',
                'rejected',
            ])->default('request')->index();

            $table->string('mode', 10)->default('normal');

            $table->string('attendance_no')->nullable();
            $table->date('issue_date')->nullable();

            $table->decimal('amount', 10, 2)->nullable();
            $table->unsignedBigInteger('wallet_txn_id')->nullable();

            // Auto-calculated from the entered hours against the frozen syllabus
            // hours, so the record never disagrees with its subject rows.
            $table->decimal('total_percentage', 5, 2)->nullable();

            $table->text('rejection_reason')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('request_approved_at')->nullable();
            $table->timestamp('attendance_submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
