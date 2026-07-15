<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datesheets', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->string('session');
            $table->string('year')->nullable();
            $table->string('semester')->nullable();
            $table->string('batch')->nullable();        // e.g. January, July
            $table->string('exam_held');               // mm/yyyy  e.g. 06/2025
            $table->string('subject_name');
            $table->date('exam_date')->nullable();      // e.g. 2025-06-04
            $table->string('start_time')->nullable();   // e.g. 10:00 AM
            $table->string('end_time')->nullable();     // e.g. 01:00 PM
            $table->decimal('max_hours', 4, 1)->nullable(); // e.g. 3.0
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datesheets');
    }
};
