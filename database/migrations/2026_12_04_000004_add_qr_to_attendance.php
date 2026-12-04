<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * QR attendance on the existing classroom register (additive only).
 *   att_sessions.qr_until  while in the future, students can scan the class QR.
 *   att_marks.via          'qr' when the student scanned; null = marked by the teacher.
 *   att_marks.scanned_at   when the student scanned.
 *   att_marks.device       short hash of the phone's browser, to spot one phone used for several students.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('att_sessions', function (Blueprint $t) {
            $t->timestamp('qr_until')->nullable()->after('total');
        });
        Schema::table('att_marks', function (Blueprint $t) {
            $t->string('via', 10)->nullable()->after('note');
            $t->timestamp('scanned_at')->nullable()->after('via');
            $t->string('device', 16)->nullable()->after('scanned_at');
            $t->index(['att_session_id', 'device'], 'att_marks_device');
        });
    }

    public function down(): void
    {
        Schema::table('att_marks', function (Blueprint $t) {
            $t->dropIndex('att_marks_device');
            $t->dropColumn(['via', 'scanned_at', 'device']);
        });
        Schema::table('att_sessions', function (Blueprint $t) {
            $t->dropColumn('qr_until');
        });
    }
};
