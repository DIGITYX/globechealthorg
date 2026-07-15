<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_batches', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->string('session');
            $table->string('batch_month');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            // Add unique constraint to prevent duplicate batch entries
            $table->unique(['course', 'session', 'batch_month']);
            
            // Add indexes for better query performance
            $table->index(['department', 'course']);
            $table->index('session');
            $table->index('batch_month');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_batches');
    }
};
