<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * legacy_marksheet_data previously keyed on (enrollment, year, source_table),
     * which collapsed per-subject detail rows into one archive row. row_key
     * (the original row's id in the source dump) keeps every raw row archived.
     */
    public function up(): void
    {
        Schema::table('legacy_marksheet_data', function (Blueprint $table) {
            $table->dropUnique('legacy_ms_data_unique');
            $table->string('row_key', 255)->default('');
            $table->unique(['enrollment_no', 'syllabus_year', 'source_table', 'row_key'], 'legacy_ms_data_unique');
        });

        // Import-generated rows only — cleared so the archive can be rebuilt cleanly.
        DB::table('legacy_marksheet_data')->truncate();
    }

    public function down(): void
    {
        Schema::table('legacy_marksheet_data', function (Blueprint $table) {
            $table->dropUnique('legacy_ms_data_unique');
            $table->dropColumn('row_key');
            $table->unique(['enrollment_no', 'syllabus_year', 'source_table'], 'legacy_ms_data_unique');
        });
    }
};
