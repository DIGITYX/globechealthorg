<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Legacy certificate identity for imported old students. The legacy
     * clg_admission_old table stores its own certificate fields per student
     * (certificate_serial_no like "5KOFG", certificate_barcode_serial_no like
     * "QAGLYI7D", certificate_date / certificate_exam) — distinct from the
     * marksheet serials. Import + backfill copy them onto the student row so
     * the certificate prints its own legacy serial, falling back to the
     * marksheet serial when the legacy fields are empty.
     */
    public function up(): void
    {
        foreach (['oldstudents_fromnew_institute', 'oldstudents_fromnew'] as $table) {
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
        foreach (['oldstudents_fromnew_institute', 'oldstudents_fromnew'] as $table) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'certificate_serial_no')) {
                continue;
            }

            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn(['certificate_serial_no', 'certificate_barcode']);
            });
        }
    }
};
