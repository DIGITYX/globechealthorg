<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->string('id_card_path')->nullable()->after('applicant_signature');
        });
    }

    public function down(): void
    {
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->dropColumn('id_card_path');
        });
    }
};
