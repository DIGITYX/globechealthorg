<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Archive for raw legacy marksheet rows imported from the 12 root SQL files
     * (clg_old_marksheet_data / clg_old_marksheet_detail, 1st-6th year).
     * Insurance copy: even if the SQL files are deleted, the exact original
     * rows survive here per student + year.
     */
    public function up(): void
    {
        Schema::create('legacy_marksheet_data', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no', 255)->default('');
            $table->string('syllabus_year', 255)->default('');
            $table->string('source_table', 255);
            $table->longText('raw_json');
            $table->timestamps();

            $table->unique(['enrollment_no', 'syllabus_year', 'source_table'], 'legacy_ms_data_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legacy_marksheet_data');
    }
};
