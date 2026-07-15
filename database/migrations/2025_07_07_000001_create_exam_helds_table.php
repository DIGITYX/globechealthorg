<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_helds', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->string('session');
            $table->string('year')->nullable();
            $table->string('semester')->nullable();
            $table->string('batch')->nullable();
            $table->string('exam_held');                  // mm/yyyy  e.g. 06/2025
            $table->date('date_of_publication')->nullable();
            $table->date('date_of_issue')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_helds');
    }
};
