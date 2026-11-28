<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Referral system: a student refers a new student; once the new student is
 * enrolled the office approves the reward (amount set per course) and pays it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_rates', function (Blueprint $t) {
            $t->id();
            $t->string('course_name')->unique();
            $t->decimal('amount', 10, 2)->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('referrals', function (Blueprint $t) {
            $t->id();
            $t->string('referrer_source', 30);
            $t->string('referrer_enrollment', 100);
            $t->string('referrer_name')->nullable();
            $t->string('referred_source', 30)->nullable();
            $t->string('referred_enrollment', 100)->nullable();
            $t->string('referred_application_no', 100)->nullable()->unique();
            $t->string('referred_name')->nullable();
            $t->string('referred_phone', 20)->nullable();
            $t->string('course_name')->nullable();
            $t->string('channel', 12);                 // online_form, office
            $t->string('status', 10)->default('pending')->index();   // pending, approved, paid, rejected
            $t->decimal('amount', 10, 2)->nullable();  // fixed when approved
            $t->string('note')->nullable();
            $t->dateTime('approved_at')->nullable();
            $t->string('approved_by_type', 10)->nullable();
            $t->unsignedBigInteger('approved_by')->nullable();
            $t->date('paid_on')->nullable();
            $t->string('pay_mode', 12)->nullable();
            $t->string('pay_reference', 120)->nullable();
            $t->unsignedBigInteger('erp_finance_entry_id')->nullable();
            $t->string('created_by_type', 10)->nullable();
            $t->unsignedBigInteger('created_by')->nullable();
            $t->timestamps();
            $t->index(['referrer_source', 'referrer_enrollment']);
            $t->unique(['referred_source', 'referred_enrollment']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
        Schema::dropIfExists('referral_rates');
    }
};
