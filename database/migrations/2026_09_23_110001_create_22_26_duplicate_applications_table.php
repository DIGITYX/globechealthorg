<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * STUDENT 22-26 DUPLICATE document applications — same structure and flow
     * as the old-student duplicate (old_duplicate_applications/documents):
     * institute applies for copies of already-generated documents, admin
     * approves (eligibility + wallet debit + per-document date of issue), and
     * every issued copy gets its own unique duplicate number.
     */
    public function up(): void
    {
        if (!Schema::hasTable('t226_duplicate_applications')) {
            Schema::create('t226_duplicate_applications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('institute_id');
                $table->string('institute_name');
                $table->string('enrollment_no');
                $table->string('student_name');
                $table->string('course')->nullable();
                $table->string('department')->nullable();
                $table->enum('status', ['request', 'approved', 'rejected'])->default('request');
                $table->decimal('total_amount', 10, 2)->unsigned()->nullable();
                $table->unsignedBigInteger('wallet_txn_id')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->timestamp('requested_at')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->index(['institute_id', 'status']);
                $table->index(['enrollment_no', 'status']);
            });
        }

        if (!Schema::hasTable('t226_duplicate_documents')) {
            Schema::create('t226_duplicate_documents', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('application_id');
                // transcript | marksheet | certificate | lor | moi | migration | consolidated
                $table->string('doc_type');
                // Reference to the ORIGINAL document this duplicate re-issues:
                //   transcript   -> old_transcripts.id (section 22_26)
                //   marksheet    -> old_marksheet_semesters_22_26.id
                //   lor/moi/migration/consolidated -> their table ids
                $table->unsignedBigInteger('source_id')->nullable();
                // Copy label for marksheet duplicates, e.g. "1st Semester"
                $table->string('doc_label')->nullable();
                $table->decimal('fee', 10, 2)->unsigned()->nullable();
                $table->date('date_of_issue')->nullable();
                // Unique number printed on the duplicate (barcode/QR encode this).
                $table->string('duplicate_no')->nullable()->unique();
                $table->timestamps();

                $table->foreign('application_id')
                    ->references('id')
                    ->on('t226_duplicate_applications')
                    ->onDelete('cascade');
                $table->index('application_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('t226_duplicate_documents');
        Schema::dropIfExists('t226_duplicate_applications');
    }
};
