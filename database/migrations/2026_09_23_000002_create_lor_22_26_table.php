<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * LOR (Letter of Recommendation) requests for STUDENT 22-26.
     * Simplified transcript-style flow: institute sends a request → admin
     * approves (eligibility + wallet debit) → institute sees the approved LOR.
     * No hours stage.
     */
    public function up(): void
    {
        if (!Schema::hasTable('lor_22_26')) {
            Schema::create('lor_22_26', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('institute_id');
                $table->string('institute_name');
                $table->string('enrollment_no');
                $table->string('student_name');
                $table->string('course')->nullable();
                $table->string('department')->nullable();

                // Lifecycle: request → approved | rejected
                $table->enum('status', ['request', 'approved', 'rejected'])->default('request');
                $table->decimal('amount', 10, 2)->nullable();       // fee debited at approval
                $table->unsignedBigInteger('wallet_txn_id')->nullable();
                $table->string('lor_no')->nullable();               // RAHSC/LOR/{year}/{5 digits}
                $table->date('issue_date')->nullable();             // date of issue entered at approval
                $table->string('serial_no', 20)->nullable();        // site-wide unique
                $table->string('barcode', 30)->nullable();          // site-wide unique
                $table->text('rejection_reason')->nullable();

                $table->timestamp('requested_at')->nullable();
                $table->timestamp('approved_at')->nullable();

                $table->timestamps();

                $table->index('enrollment_no');
                $table->index('institute_id');
                $table->index('status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lor_22_26');
    }
};
