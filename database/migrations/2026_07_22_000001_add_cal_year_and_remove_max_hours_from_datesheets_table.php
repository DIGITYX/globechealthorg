<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('datesheets', function (Blueprint $table) {
            $table->string('cal_year', 4)->nullable()->after('batch')->comment('Calendar year parsed from session, e.g. 2025');
        });
    }

    public function down(): void
    {
        Schema::table('datesheets', function (Blueprint $table) {
            $table->dropColumn('cal_year');
        });
    }
};
