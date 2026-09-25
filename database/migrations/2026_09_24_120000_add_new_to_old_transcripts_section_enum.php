<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * NEW-STUDENT transcript requests reuse the shared old_transcripts table with
 * section='new' — the enum must know that value (it already carries 'old'
 * and '22_26' for the other two flows).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE old_transcripts MODIFY section ENUM('old', '22_26', 'new') NOT NULL DEFAULT 'old'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE old_transcripts MODIFY section ENUM('old', '22_26') NOT NULL DEFAULT 'old'");
    }
};
