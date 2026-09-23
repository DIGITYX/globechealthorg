<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Consolidated Marksheet requests for STUDENT 22-26.
     * Same simplified flow as LOR/MOI: institute sends a request → admin
     * approves (eligibility + wallet debit) → institute views the approved
     * document. One consolidated sheet combining every approved year's marks.
     */
    public function up(): void
    {
        if (!Schema::hasTable('consolidated_marksheet_22_26')) {
            Schema::create('consolidated_marksheet_22_26', function (Blueprint $table) {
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
                $table->string('consolidated_no')->nullable();      // RAHSC/CM/{year}/{5 digits}
                $table->json('years')->nullable();                  // approved years frozen at approval
                $table->date('issue_date')->nullable();             // date of issue set at approval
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
        Schema::dropIfExists('consolidated_marksheet_22_26');
    }
};
