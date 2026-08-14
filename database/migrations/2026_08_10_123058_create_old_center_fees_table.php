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
        Schema::create('old_center_fees', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->decimal('old_fee1', 10, 2)->unsigned()->default(0);
            $table->decimal('old_fee2', 10, 2)->unsigned()->default(0);
            $table->decimal('old_fee3', 10, 2)->unsigned()->default(0);
            $table->decimal('consultant_fee', 10, 2)->unsigned()->default(0);
            $table->timestamps();

            $table->unique(['department', 'course'], 'unique_old_dept_course_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('old_center_fees');
    }
};
