<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * NEW-STUDENT duplicate document applications + document copies — mirrors
 * t226_duplicate_applications / t226_duplicate_documents exactly.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('new_duplicate_applications')) {
            Schema::create('new_duplicate_applications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('institute_id');
                $table->string('institute_name');
                $table->string('enrollment_no');
                $table->string('student_name');
                $table->string('course')->nullable();
                $table->string('department')->nullable();

                // Lifecycle: request → approved | rejected
                $table->enum('status', ['request', 'approved', 'rejected'])->default('request');
                $table->decimal('total_amount', 10, 2)->nullable();
                $table->unsignedBigInteger('wallet_txn_id')->nullable();
                $table->text('rejection_reason')->nullable();

                $table->timestamp('requested_at')->nullable();
                $table->timestamp('approved_at')->nullable();

                $table->timestamps();

                $table->index('enrollment_no');
                $table->index('institute_id');
                $table->index('status');
            });
        }

        if (!Schema::hasTable('new_duplicate_documents')) {
            Schema::create('new_duplicate_documents', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('application_id');
                $table->string('doc_type');            // transcript|marksheet|certificate|lor|moi|migration|consolidated
                $table->unsignedBigInteger('source_id')->nullable();
                $table->string('doc_label')->nullable(); // syllabus_year for marksheet copies
                $table->decimal('fee', 10, 2)->default(0);
                $table->string('duplicate_no')->nullable(); // DM|CD|TRD numbers
                $table->date('date_of_issue')->nullable();

                $table->timestamps();

                $table->index('application_id');
                $table->index('doc_type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('new_duplicate_documents');
        Schema::dropIfExists('new_duplicate_applications');
    }
};
