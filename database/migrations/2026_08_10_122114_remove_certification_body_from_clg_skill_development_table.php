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
        // clg_skill_development is imported from clg_skill_development.sql (not created
        // by a migration), so guard for fresh test DBs where migrate:fresh runs alone.
        if (!Schema::hasTable('clg_skill_development')) {
            return;
        }

        Schema::table('clg_skill_development', function (Blueprint $table) {
            $table->dropColumn('certification_body');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('clg_skill_development')) {
            return;
        }

        Schema::table('clg_skill_development', function (Blueprint $table) {
            $table->string('certification_body')->nullable()->after('eligibility');
        });
    }
};
