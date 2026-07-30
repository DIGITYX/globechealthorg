<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_schedule_old', function (Blueprint $table) {
            $table->id();
            $table->string('department')->nullable();
            $table->string('course')->nullable();
            $table->string('session')->nullable();
            $table->string('batch_month')->nullable();
            $table->string('status')->default('active');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_schedule_old');
    }
};
