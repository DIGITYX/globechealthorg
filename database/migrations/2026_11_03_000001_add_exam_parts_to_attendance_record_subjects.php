<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Which exam parts a subject actually has, frozen from its marksheet when the
 * attendance record is snapshotted.
 *
 * A practical-only subject (no theory marks) must not ask for theory hours:
 * the entry column is disabled and prints "-". NULL means "not recorded" and is
 * treated as present, which keeps rows snapshotted before this migration working
 * exactly as before.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance_record_subjects', function (Blueprint $table) {
            $table->boolean('has_theory')->nullable()->after('subject_name');
            $table->boolean('has_practical')->nullable()->after('has_theory');
        });
    }

    public function down(): void
    {
        Schema::table('attendance_record_subjects', function (Blueprint $table) {
            $table->dropColumn(['has_theory', 'has_practical']);
        });
    }
};
