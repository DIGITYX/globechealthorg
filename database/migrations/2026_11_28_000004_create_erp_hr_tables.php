<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ERP — HR and payroll: employees (optionally linked to a staff login),
 * daily attendance, and monthly payslips. Paying a payslip writes a
 * "Salaries & wages" expense to the cash book. Bank account numbers are
 * stored encrypted.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('erp_employees', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('institute_id')->nullable()->index();
            $t->unsignedBigInteger('staff_member_id')->nullable()->unique();
            $t->string('emp_code', 20)->unique();
            $t->string('name');
            $t->string('designation')->nullable();
            $t->string('department')->nullable();
            $t->string('phone', 20)->nullable();
            $t->string('email')->nullable();
            $t->date('joined_on');
            $t->string('employment_type', 12)->default('full_time');   // full_time | part_time | contract | visiting
            $t->decimal('monthly_salary', 10, 2)->default(0);
            $t->text('bank_account')->nullable();     // encrypted
            $t->string('bank_ifsc', 15)->nullable();
            $t->string('status', 8)->default('active');                // active | left
            $t->date('left_on')->nullable();
            $t->timestamps();
        });

        Schema::create('erp_attendance', function (Blueprint $t) {
            $t->id();
            $t->foreignId('erp_employee_id')->constrained('erp_employees')->cascadeOnDelete();
            $t->date('day');
            $t->string('status', 2);                  // P present | A absent | H half day | L paid leave | U unpaid leave | O holiday / weekly off
            $t->string('note')->nullable();
            $t->string('marked_by_type', 10);
            $t->unsignedBigInteger('marked_by');
            $t->timestamps();
            $t->unique(['erp_employee_id', 'day']);
            $t->index('day');
        });

        Schema::create('erp_payslips', function (Blueprint $t) {
            $t->id();
            $t->foreignId('erp_employee_id')->constrained('erp_employees');
            $t->string('month', 7);                   // YYYY-MM
            $t->unsignedTinyInteger('days_in_month');
            $t->decimal('payable_days', 5, 1);
            $t->boolean('attendance_marked')->default(false);
            $t->decimal('base_salary', 10, 2);
            $t->decimal('earned', 10, 2);
            $t->decimal('bonus', 10, 2)->default(0);
            $t->decimal('deductions', 10, 2)->default(0);
            $t->string('deduction_note')->nullable();
            $t->decimal('net_pay', 10, 2);
            $t->string('status', 8)->default('draft');  // draft | final | paid
            $t->date('paid_on')->nullable();
            $t->string('pay_mode', 12)->nullable();
            $t->string('pay_reference', 120)->nullable();
            $t->unsignedBigInteger('erp_finance_entry_id')->nullable();
            $t->timestamps();
            $t->unique(['erp_employee_id', 'month']);
            $t->index('month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('erp_payslips');
        Schema::dropIfExists('erp_attendance');
        Schema::dropIfExists('erp_employees');
    }
};
