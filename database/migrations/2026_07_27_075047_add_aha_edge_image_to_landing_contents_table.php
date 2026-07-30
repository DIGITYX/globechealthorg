<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('landing_contents', 'aha_edge_image')) {
            Schema::table('landing_contents', function (Blueprint $table) {
                $table->string('aha_edge_image')->nullable()->after('landing_videofile');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('landing_contents', 'aha_edge_image')) {
            Schema::table('landing_contents', function (Blueprint $table) {
                $table->dropColumn('aha_edge_image');
            });
        }
    }
};
