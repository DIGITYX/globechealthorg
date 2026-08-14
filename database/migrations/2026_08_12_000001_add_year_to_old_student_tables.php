<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the `year` field to the 4 old-student admission tables
     * (admin + institute, old + 22-26).
     */
    public function up(): void
    {
        $tables = [
            'oldstudents_fromnew',
            'oldstudents_fromnew_institute',
            'oldstudents_fromnew_22_26',
            'oldstudents_fromnew_institute_22_26',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'year')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->string('year')->nullable()->after('old_months');
                });
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'oldstudents_fromnew',
            'oldstudents_fromnew_institute',
            'oldstudents_fromnew_22_26',
            'oldstudents_fromnew_institute_22_26',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'year')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropColumn('year');
                });
            }
        }
    }
};
