<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('syllabus', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->string('year')->nullable();
            $table->string('semester')->nullable();
            $table->string('subject_name');
            $table->unsignedInteger('theory_max_marks');
            $table->unsignedInteger('theory_max_hours');
            $table->unsignedInteger('practical_max_marks');
            $table->unsignedInteger('practical_max_hours');
            $table->text('topic')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('syllabus');
    }
};
