<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admit_cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id');
            $table->unsignedBigInteger('student_id');
            $table->string('session');
            $table->string('batch')->nullable();
            $table->string('exam_held')->nullable();
            $table->enum('status', ['pending', 'approved', 'hold'])->default('pending');
            $table->timestamp('generated_at')->nullable();
            $table->unsignedBigInteger('hold_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admit_cards');
    }
};
