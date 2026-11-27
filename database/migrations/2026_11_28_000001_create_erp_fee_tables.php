<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ERP — student fees. A fee plan (per course) lists the instalments; a
 * student's fee account copies them as dues; receipts record money received
 * (offline: cash, UPI, bank, cheque). The balance is always charges minus
 * discount minus valid receipts. Centre-owned plans and accounts will carry
 * institute_id (centre subscriptions, later); null = head office.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('erp_fee_plans', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('institute_id')->nullable()->index();
            $t->string('course_name')->index();
            $t->string('name');
            $t->boolean('is_active')->default(true);
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->timestamps();
        });

        Schema::create('erp_fee_plan_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('erp_fee_plan_id')->constrained('erp_fee_plans')->cascadeOnDelete();
            $t->string('label');
            $t->decimal('amount', 10, 2);
            $t->unsignedSmallInteger('due_after_months')->default(0);
            $t->unsignedSmallInteger('position')->default(0);
        });

        Schema::create('erp_fee_accounts', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('institute_id')->nullable()->index();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->string('student_name')->nullable();
            $t->string('course_name')->nullable();
            $t->string('session')->nullable();
            $t->string('centre_name')->nullable();
            $t->unsignedBigInteger('erp_fee_plan_id')->nullable();
            $t->decimal('discount', 10, 2)->default(0);
            $t->string('discount_note')->nullable();
            $t->date('start_date');
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->timestamps();
            $t->unique(['student_source', 'enrollment_no'], 'erp_fee_account_student');
            $t->index(['course_name', 'session']);
        });

        Schema::create('erp_fee_dues', function (Blueprint $t) {
            $t->id();
            $t->foreignId('erp_fee_account_id')->constrained('erp_fee_accounts')->cascadeOnDelete();
            $t->string('label');
            $t->decimal('amount', 10, 2);
            $t->date('due_date');
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('erp_receipts', function (Blueprint $t) {
            $t->id();
            $t->string('receipt_no', 40)->unique();
            $t->foreignId('erp_fee_account_id')->constrained('erp_fee_accounts');
            $t->decimal('amount', 10, 2);
            $t->date('paid_on');
            $t->string('mode', 12);                        // cash | upi | bank | cheque | online
            $t->string('reference', 120)->nullable();
            $t->string('note', 500)->nullable();
            $t->string('received_by_type', 10);
            $t->unsignedBigInteger('received_by');
            $t->dateTime('cancelled_at')->nullable();
            $t->string('cancel_reason')->nullable();
            $t->string('cancelled_by_type', 10)->nullable();
            $t->unsignedBigInteger('cancelled_by')->nullable();
            $t->timestamps();
            $t->index(['erp_fee_account_id', 'cancelled_at']);
            $t->index('paid_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('erp_receipts');
        Schema::dropIfExists('erp_fee_dues');
        Schema::dropIfExists('erp_fee_accounts');
        Schema::dropIfExists('erp_fee_plan_items');
        Schema::dropIfExists('erp_fee_plans');
    }
};
