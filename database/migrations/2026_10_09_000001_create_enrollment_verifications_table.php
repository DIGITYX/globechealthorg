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
        Schema::create('enrollment_verifications', function (Blueprint $table) {
            $table->id();
            // Unique reference number shown to the applicant, e.g. EVF1234567
            $table->string('ref_no', 20)->unique();

            // Applicant / request details
            $table->string('applicant_name');
            // self | father_mother | private_employer | government_employer
            $table->string('relationship', 30);
            $table->string('email')->nullable();
            // education | job
            $table->string('verification_for', 20);
            $table->string('verification_document')->nullable();   // jpg / jpeg / png
            $table->string('mobile_no', 10)->index();
            $table->string('candidate_name');
            $table->string('enrollment_no');
            $table->string('marksheet_degree_no')->nullable();
            $table->string('id_proof')->nullable();                // jpg / jpeg / png
            $table->text('address');
            $table->boolean('send_via_mail')->default(false);      // send verification by email
            $table->boolean('send_via_post')->default(false);      // post it to the address above

            // Payment — government applicants pay nothing
            $table->decimal('fee_amount', 10, 2)->default(0);
            $table->string('payment_mode', 20)->nullable();          // qr | bank_transfer
            $table->string('payment_transaction_id')->nullable();
            $table->string('payment_document')->nullable();          // screenshot / receipt
            $table->string('payment_status', 20)->default('pending'); // pending | submitted | not_required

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
        Schema::dropIfExists('enrollment_verifications');
    }
};
