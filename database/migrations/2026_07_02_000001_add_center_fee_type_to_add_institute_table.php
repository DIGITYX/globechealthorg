<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            $table->enum('center_fee_type', ['center1', 'center2', 'center3'])->nullable()->after('institute_status');
        });
    }

    public function down(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            $table->dropColumn('center_fee_type');
        });
    }
};
