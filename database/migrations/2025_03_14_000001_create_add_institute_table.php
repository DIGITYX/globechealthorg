<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('add_institute', function (Blueprint $table) {
            $table->id();
            $table->string('institute_name');
            $table->string('institute_email')->unique();
            $table->date('institute_date');
            $table->date('institute_end_date');
            $table->string('password');
            $table->string('password_show');
            $table->string('institute_code')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('add_institute');
    }
};
