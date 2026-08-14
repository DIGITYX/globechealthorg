<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('occupied_old', function (Blueprint $table) {
            if (!Schema::hasColumn('occupied_old', 'year')) {
                $table->string('year', 10)->nullable()->after('session');
            }
        });
    }

    public function down(): void
    {
        Schema::table('occupied_old', function (Blueprint $table) {
            if (Schema::hasColumn('occupied_old', 'year')) {
                $table->dropColumn('year');
            }
        });
    }
};
