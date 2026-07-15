<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('oldstudents_fromnew', 'passout_status')) {
            Schema::table('oldstudents_fromnew', function (Blueprint $table) {
                $table->string('passout_status')->nullable()->default('not_applied')->after('status');
            });
        }
        if (!Schema::hasColumn('oldstudents_fromnew_institute', 'passout_status')) {
            Schema::table('oldstudents_fromnew_institute', function (Blueprint $table) {
                $table->string('passout_status')->nullable()->default('not_applied')->after('status');
            });
        }
    }

    public function down(): void
    {
        Schema::table('oldstudents_fromnew', function (Blueprint $table) {
            if (Schema::hasColumn('oldstudents_fromnew', 'passout_status')) {
                $table->dropColumn('passout_status');
            }
        });
        Schema::table('oldstudents_fromnew_institute', function (Blueprint $table) {
            if (Schema::hasColumn('oldstudents_fromnew_institute', 'passout_status')) {
                $table->dropColumn('passout_status');
            }
        });
    }
};
