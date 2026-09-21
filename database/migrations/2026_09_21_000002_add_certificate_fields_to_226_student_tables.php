<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Certificate identity columns for the 22-26 section. The certificate's
     * own (serial_no, bar_code) pair is generated when the student's LAST
     * marksheet is approved and stored here, mirroring the old-student
     * section's certificate_serial_no / certificate_barcode columns.
     */
    public function up(): void
    {
        foreach (['oldstudents_fromnew_institute_22_26', 'oldstudents_fromnew_22_26'] as $table) {
            if (!Schema::hasTable($table) || Schema::hasColumn($table, 'certificate_serial_no')) {
                continue;
            }

            Schema::table($table, function (Blueprint $table) {
                $table->string('certificate_serial_no')->nullable()->after('serial_no');
                $table->string('certificate_barcode')->nullable()->after('certificate_serial_no');
            });
        }
    }

    public function down(): void
    {
        foreach (['oldstudents_fromnew_institute_22_26', 'oldstudents_fromnew_22_26'] as $table) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'certificate_serial_no')) {
                continue;
            }

            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn(['certificate_serial_no', 'certificate_barcode']);
            });
        }
    }
};
