<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('syllabus', function (Blueprint $table) {
            $table->string('theory_max_marks')->change();
            $table->string('theory_max_hours')->change();
        });
    }

    public function down(): void
    {
        Schema::table('syllabus', function (Blueprint $table) {
            $table->unsignedInteger('theory_max_marks')->change();
            $table->unsignedInteger('theory_max_hours')->change();
        });
    }
};
