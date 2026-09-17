<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('create_department', function (Blueprint $table) {
            if (!Schema::hasColumn('create_department', 'full_payment')) {
                $table->boolean('full_payment')->default(false)->after('has_syllabus');
            }
        });
    }

    public function down(): void
    {
        Schema::table('create_department', function (Blueprint $table) {
            if (Schema::hasColumn('create_department', 'full_payment')) {
                $table->dropColumn('full_payment');
            }
        });
    }
};
