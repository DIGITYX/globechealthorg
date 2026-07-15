<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('online_applications', function (Blueprint $table) {
            $table->string('online_applicant_cyear', 50)->nullable()->after('online_applicant_csession');
        });
    }

    public function down(): void
    {
        Schema::table('online_applications', function (Blueprint $table) {
            $table->dropColumn('online_applicant_cyear');
        });
    }
};
