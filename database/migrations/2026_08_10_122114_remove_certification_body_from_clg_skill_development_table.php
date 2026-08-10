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
        Schema::table('clg_skill_development', function (Blueprint $table) {
            $table->dropColumn('certification_body');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clg_skill_development', function (Blueprint $table) {
            $table->string('certification_body')->nullable()->after('eligibility');
        });
    }
};
