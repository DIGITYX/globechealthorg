<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pledges', function (Blueprint $table) {
            $table->id();
            $table->string('pledge_no', 20)->unique();
            $table->string('name');
            $table->string('profile_picture')->nullable();
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('mobile_no', 10)->index(); // unique among pending/approved pledges (rejected frees the number)
            $table->string('email')->nullable();
            $table->string('nationality')->nullable();
            $table->date('dob')->nullable();
            $table->string('village')->nullable();
            $table->string('post')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('pin', 10)->nullable();
            $table->string('state')->nullable();
            $table->string('professional_qualification')->nullable();
            $table->string('pledge_field')->nullable();
            $table->string('gender')->nullable();
            $table->string('religion')->nullable();
            // Payment
            $table->string('payment_mode', 20)->nullable();          // qr | bank_transfer
            $table->string('payment_transaction_id')->nullable();
            $table->string('payment_document')->nullable();          // screenshot / receipt
            $table->string('payment_status', 20)->default('pending'); // pending | submitted
            // Flow
            $table->string('status', 20)->default('pending');         // pending | approved | rejected
            $table->text('rejected_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pledges');
    }
};
