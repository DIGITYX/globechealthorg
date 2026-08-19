<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('old_marksheet_submits', function (Blueprint $table) {
            $table->string('subject_code', 100)->nullable()->after('subject_name');
        });

        Schema::table('old_marksheet_submits_22_26', function (Blueprint $table) {
            $table->string('subject_code', 100)->nullable()->after('subject_name');
        });
    }

    public function down(): void
    {
        Schema::table('old_marksheet_submits', function (Blueprint $table) {
            $table->dropColumn('subject_code');
        });

        Schema::table('old_marksheet_submits_22_26', function (Blueprint $table) {
            $table->dropColumn('subject_code');
        });
    }
};
