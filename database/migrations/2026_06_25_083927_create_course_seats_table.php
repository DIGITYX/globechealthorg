<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_seats', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->string('session');
            $table->string('month');
            $table->unsignedInteger('total_seat');
            $table->timestamps();

            // One record per dept + course + session + month
            $table->unique(['department', 'course', 'session', 'month'], 'unique_seat_slot');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_seats');
    }
};
