<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_portal_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no')->unique();
            $table->enum('student_type', [
                'admin', 'institute', 'online',
                'old_institute', 'old_admin',
                '226_institute', '226_admin',
            ]);
            $table->string('full_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->date('dob')->nullable();
            $table->string('course')->nullable();
            $table->string('institute')->nullable();
            $table->string('session')->nullable();
            $table->text('address')->nullable();
            $table->string('profile_image')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            $table->index('student_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_portal_profiles');
    }
};
