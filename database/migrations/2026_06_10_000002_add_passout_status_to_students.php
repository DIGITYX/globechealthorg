<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            $table->string('passout_status')->default('not_applied')->after('status');
        });

        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->string('passout_status')->default('not_applied')->after('status');
        });

        Schema::table('online_applications', function (Blueprint $table) {
            $table->string('passout_status')->default('not_applied')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            $table->dropColumn('passout_status');
        });

        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->dropColumn('passout_status');
        });

        Schema::table('online_applications', function (Blueprint $table) {
            $table->dropColumn('passout_status');
        });
    }
};
