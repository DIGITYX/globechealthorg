<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('old_duplicate_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id');
            $table->string('institute_name');
            $table->string('enrollment_no');
            $table->string('student_name');
            $table->string('course');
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

        Schema::create('old_duplicate_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('application_id');
            // transcript | marksheet | certificate
            $table->string('doc_type');
            // Reference to the ORIGINAL document this duplicate re-issues:
            //   transcript -> old_transcripts.id
            //   marksheet  -> old_marksheet_semesters.id
            $table->unsignedBigInteger('source_id')->nullable();
            // Copy label for marksheet duplicates, e.g. "2nd Year"
            $table->string('doc_label')->nullable();
            $table->decimal('fee', 10, 2)->unsigned()->nullable();
            $table->date('date_of_issue')->nullable();
            // Unique number printed on the duplicate (barcode/QR encode this).
            $table->string('duplicate_no')->nullable()->unique();
            $table->timestamps();

            $table->foreign('application_id')
                ->references('id')
                ->on('old_duplicate_applications')
                ->onDelete('cascade');
            $table->index('application_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('old_duplicate_documents');
        Schema::dropIfExists('old_duplicate_applications');
    }
};
