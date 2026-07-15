<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('center_fees', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->decimal('center_fee1', 10, 2)->unsigned()->default(0);
            $table->decimal('center_fee2', 10, 2)->unsigned()->default(0);
            $table->decimal('center_fee3', 10, 2)->unsigned()->default(0);
            $table->decimal('old_fee', 10, 2)->unsigned()->default(0);
            $table->decimal('consultant_fee', 10, 2)->unsigned()->default(0);
            $table->timestamps();

            $table->unique(['department', 'course'], 'unique_dept_course_fee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('center_fees');
    }
};
