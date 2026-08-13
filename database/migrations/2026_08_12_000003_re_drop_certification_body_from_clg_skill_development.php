<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * clg_skill_development is a raw import from clg_skill_development.sql. The
 * migration 2026_08_10_122114 removed certification_body, but a later re-import
 * of the dump re-created the column as NOT NULL (no default). Because that
 * migration is already marked as ran, it will never run again — so this guarded
 * migration re-drops the column on any environment (including fresh test DBs).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('clg_skill_development')) {
            return;
        }

        Schema::table('clg_skill_development', function (Blueprint $table) {
            if (Schema::hasColumn('clg_skill_development', 'certification_body')) {
                $table->dropColumn('certification_body');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('clg_skill_development')) {
            return;
        }

        Schema::table('clg_skill_development', function (Blueprint $table) {
            if (!Schema::hasColumn('clg_skill_development', 'certification_body')) {
                $table->string('certification_body')->nullable()->after('eligibility');
            }
        });
    }
};
