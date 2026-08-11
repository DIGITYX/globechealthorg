<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The academic-old tables (clg_department_old, clg_skill_development) are raw
 * imports from clg_department_old.sql / clg_skill_development.sql. Earlier
 * migrations added extra columns to them, but a later re-import of the dumps
 * dropped those columns. This migration re-adds them (guarded, so it is safe
 * to run on any environment — including fresh test DBs) and backfills the
 * course → department mapping from the surviving department row.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('clg_department_old')) {
            Schema::table('clg_department_old', function (Blueprint $table) {
                if (!Schema::hasColumn('clg_department_old', 'department_content')) {
                    $table->text('department_content')->nullable()->after('department');
                }
                if (!Schema::hasColumn('clg_department_old', 'is_visible')) {
                    $table->boolean('is_visible')->default(true)->after('status');
                }
            });

            // Make sure the surviving department row is visible (fresh import
            // from the dump has no is_visible value; default handles new rows).
            DB::table('clg_department_old')
                ->where('deleted', 0)
                ->whereNull('is_visible')
                ->update(['is_visible' => 1]);
        }

        if (Schema::hasTable('clg_skill_development')) {
            Schema::table('clg_skill_development', function (Blueprint $table) {
                if (!Schema::hasColumn('clg_skill_development', 'department')) {
                    $table->string('department')->nullable()->after('short_name');
                }
            });

            // Backfill course → department from the department table (data-driven,
            // mirrors what academic:import-226 does for the 22-26 tables).
            if (Schema::hasColumn('clg_skill_development', 'department') && Schema::hasTable('clg_department_old')) {
                $deptName = DB::table('clg_department_old')->where('deleted', 0)->value('department');
                if ($deptName) {
                    DB::table('clg_skill_development')
                        ->where(fn ($q) => $q->whereNull('department')->orWhere('department', ''))
                        ->update(['department' => $deptName]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('clg_department_old')) {
            Schema::table('clg_department_old', function (Blueprint $table) {
                if (Schema::hasColumn('clg_department_old', 'department_content')) {
                    $table->dropColumn('department_content');
                }
                if (Schema::hasColumn('clg_department_old', 'is_visible')) {
                    $table->dropColumn('is_visible');
                }
            });
        }

        if (Schema::hasTable('clg_skill_development')) {
            Schema::table('clg_skill_development', function (Blueprint $table) {
                if (Schema::hasColumn('clg_skill_development', 'department')) {
                    $table->dropColumn('department');
                }
            });
        }
    }
};
