<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_online_payments', function (Blueprint $table) {
            $table->id();
            $table->string('student_enrollment_no_three');
            $table->string('online_tr_id');
            $table->string('online_tr_supported_document');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_online_payments');
    }
};
