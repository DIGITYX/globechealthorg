<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            if (!Schema::hasColumn('studentpersonaldetails', 'applicant_signature')) {
                $table->string('applicant_signature')->nullable()->after('applicant_aadhaar');
            }
        });
    }

    public function down(): void
    {
        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            if (Schema::hasColumn('studentpersonaldetails', 'applicant_signature')) {
                $table->dropColumn('applicant_signature');
            }
        });
    }
};
