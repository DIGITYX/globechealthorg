<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration Card requests for a NEW STUDENT.
 * Same simplified flow as LOR/MOI.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('migration_new')) {
            Schema::create('migration_new', function (Blueprint $table) {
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
                $table->string('migration_no')->nullable();         // RAHSC/MIG/{year}/{5 digits}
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
        Schema::dropIfExists('migration_new');
    }
};
