<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('create_department', function (Blueprint $table) {
            $table->id();
            $table->string('academic_department_name')->unique();
            $table->text('academic_department_content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('create_department');
    }
};
