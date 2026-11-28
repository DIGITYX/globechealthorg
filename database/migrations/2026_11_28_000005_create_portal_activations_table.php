<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Student portal activation. The first year after admission is free; from
 * then on a yearly activation fee keeps the portal open. A student sends a
 * payment proof (like a centre's wallet credit request); the admin approves
 * it for one year, or records an office payment directly.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_activations', function (Blueprint $t) {
            $t->id();
            $t->string('student_source', 30);
            $t->string('enrollment_no', 100);
            $t->string('student_name')->nullable();
            $t->decimal('amount', 10, 2);
            $t->string('payment_mode', 12);          // upi | bank | cash
            $t->string('payment_reference', 120)->nullable();
            $t->date('payment_date');
            $t->string('screenshot')->nullable();    // private disk
            $t->string('status', 10)->default('pending');   // pending | approved | rejected
            $t->string('admin_note')->nullable();
            $t->date('valid_from')->nullable();
            $t->date('valid_until')->nullable();
            $t->dateTime('requested_at');
            $t->dateTime('actioned_at')->nullable();
            $t->string('actioned_by_type', 10)->nullable();
            $t->unsignedBigInteger('actioned_by')->nullable();
            $t->timestamps();
            $t->index(['student_source', 'enrollment_no', 'status'], 'portal_act_student');
            $t->index(['status', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_activations');
    }
};
