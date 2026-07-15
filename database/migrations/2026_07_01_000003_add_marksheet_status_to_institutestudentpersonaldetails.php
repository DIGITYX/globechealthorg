<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            if (!Schema::hasColumn('institutestudentpersonaldetails', 'marksheet_status')) {
                $table->string('marksheet_status')->default('pending')->after('status');
            }
            if (!Schema::hasColumn('institutestudentpersonaldetails', 'marksheet_rejected_reason')) {
                $table->text('marksheet_rejected_reason')->nullable()->after('rejected_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            if (Schema::hasColumn('institutestudentpersonaldetails', 'marksheet_rejected_reason')) {
                $table->dropColumn('marksheet_rejected_reason');
            }
            if (Schema::hasColumn('institutestudentpersonaldetails', 'marksheet_status')) {
                $table->dropColumn('marksheet_status');
            }
        });
    }
};
