<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Supporting documents collected by the admission forms (new / old / 22-26, in
 * both the admin and the institute panel):
 *
 *   category_document   – the caste/category certificate, required when the
 *                         category is anything other than "Unreversed"
 *   disability_document – the disability certificate, required when the student
 *                         is physically challenged ("Yes")
 *
 * Both are PDF uploads of at most 300KB. The admin form and the institute form
 * write to the same tables, so each table needs them once.
 */
return new class extends Migration
{
    private const TABLES = [
        'institutestudentpersonaldetails',
        'oldstudents_fromnew_institute',
        'oldstudents_fromnew_institute_22_26',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) {
                if (! Schema::hasColumn($blueprint->getTable(), 'category_document')) {
                    $blueprint->string('category_document')->nullable()->after('status');
                }
                if (! Schema::hasColumn($blueprint->getTable(), 'disability_document')) {
                    $blueprint->string('disability_document')->nullable()->after('category_document');
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropColumn(['category_document', 'disability_document']);
            });
        }
    }
};
