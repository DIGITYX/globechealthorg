<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clg_skill_development', function (Blueprint $table) {
            if (!Schema::hasColumn('clg_skill_development', 'department')) {
                $table->string('department')->nullable()->after('short_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('clg_skill_development', function (Blueprint $table) {
            $table->dropColumn('department');
        });
    }
};
