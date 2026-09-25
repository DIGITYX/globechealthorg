<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * NEW-STUDENT transcript requests — reuse the SHARED old_transcripts +
 * old_transcript_subjects tables with section='new', exactly how the 22-26
 * flow stores its transcripts (section='22_26'). Same lifecycle:
 * request → admin approve (fee+wallet) → pending (hours) → submitted →
 * approved | rejected.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('old_transcripts', 'institute_name')) {
            Schema::table('old_transcripts', function (Blueprint $table) {
                $table->string('institute_name')->nullable()->after('institute_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('old_transcripts', 'institute_name')) {
            Schema::table('old_transcripts', function (Blueprint $table) {
                $table->dropColumn('institute_name');
            });
        }
    }
};
