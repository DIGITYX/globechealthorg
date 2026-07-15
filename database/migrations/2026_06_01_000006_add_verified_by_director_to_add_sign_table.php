<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('add_sign', function (Blueprint $table) {
            $table->string('verified_by')->nullable()->after('checked_by');
            $table->string('director_academics')->nullable()->after('verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('add_sign', function (Blueprint $table) {
            $table->dropColumn(['verified_by', 'director_academics']);
        });
    }
};
