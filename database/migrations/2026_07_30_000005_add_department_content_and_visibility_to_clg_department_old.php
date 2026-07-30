<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clg_department_old', function (Blueprint $table) {
            if (!Schema::hasColumn('clg_department_old', 'department_content')) {
                $table->text('department_content')->nullable()->after('department');
            }
            if (!Schema::hasColumn('clg_department_old', 'is_visible')) {
                $table->boolean('is_visible')->default(true)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('clg_department_old', function (Blueprint $table) {
            $table->dropColumn(['department_content', 'is_visible']);
        });
    }
};
