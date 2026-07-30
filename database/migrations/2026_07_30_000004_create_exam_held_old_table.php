<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_held_old', function (Blueprint $table) {
            $table->id();
            $table->string('department')->nullable();
            $table->string('course')->nullable();
            $table->string('session')->nullable();
            $table->string('year')->nullable();
            $table->string('semester')->nullable();
            $table->string('batch')->nullable();
            $table->string('exam_held')->nullable();
            $table->date('date_of_publication')->nullable();
            $table->date('date_of_issue')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_held_old');
    }
};
