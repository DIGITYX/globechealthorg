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
            $table->text('online-tr-id')->nullable();
            $table->string('online-tr-supported-document')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_online_payments');
    }
};
