<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One transcript table for both sections — 'old' keeps the existing
     * old-student flow untouched, '22_26' rows drive the identical 22-26 flow.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('old_transcripts', 'section')) {
            Schema::table('old_transcripts', function (Blueprint $table) {
                $table->enum('section', ['old', '22_26'])->default('old')->after('id');
                $table->index(['section', 'status']);
                $table->index(['section', 'institute_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('old_transcripts', 'section')) {
            Schema::table('old_transcripts', function (Blueprint $table) {
                $table->dropIndex(['section', 'status']);
                $table->dropIndex(['section', 'institute_id']);
                $table->dropColumn('section');
            });
        }
    }
};
