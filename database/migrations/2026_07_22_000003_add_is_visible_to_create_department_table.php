<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('create_department', function (Blueprint $table) {
            if (!Schema::hasColumn('create_department', 'is_visible')) {
                $table->boolean('is_visible')->default(true)->after('academic_department_content');
            }
        });
    }

    public function down(): void
    {
        Schema::table('create_department', function (Blueprint $table) {
            if (Schema::hasColumn('create_department', 'is_visible')) {
                $table->dropColumn('is_visible');
            }
        });
    }
};
