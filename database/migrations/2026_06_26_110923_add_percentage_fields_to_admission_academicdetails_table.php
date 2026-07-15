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
        Schema::table('admission_academicdetails', function (Blueprint $table) {
            $table->decimal('class_tenth_percentage', 5, 2)->nullable()->after('class_tenth');
            $table->decimal('class_twelveth_percentage', 5, 2)->nullable()->after('class_twelveth');
            $table->decimal('diploma_percentage', 5, 2)->nullable()->after('diploma');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admission_academicdetails', function (Blueprint $table) {
            $table->dropColumn(['class_tenth_percentage', 'class_twelveth_percentage', 'diploma_percentage']);
        });
    }
};
