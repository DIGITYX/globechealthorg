<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('occupied_old', function (Blueprint $table) {
            $table->id();
            $table->string('department')->nullable();
            $table->string('course')->nullable();
            $table->string('session')->nullable();
            $table->string('month')->nullable();
            $table->integer('total_seats')->default(0);
            $table->integer('filled_seats')->default(0);
            $table->string('status')->default('active');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('occupied_old');
    }
};
