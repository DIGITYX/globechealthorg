<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('create_department', function (Blueprint $table) {
            if (!Schema::hasColumn('create_department', 'has_syllabus')) {
                $table->boolean('has_syllabus')->default(true)->after('is_visible');
            }
        });
    }

    public function down(): void
    {
        Schema::table('create_department', function (Blueprint $table) {
            if (Schema::hasColumn('create_department', 'has_syllabus')) {
                $table->dropColumn('has_syllabus');
            }
        });
    }
};
