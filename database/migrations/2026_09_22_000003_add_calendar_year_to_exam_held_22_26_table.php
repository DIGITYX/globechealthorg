<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_held_22_26', function (Blueprint $table) {
            $table->string('calendar_year')->nullable()->after('semester');
        });
    }

    public function down(): void
    {
        Schema::table('exam_held_22_26', function (Blueprint $table) {
            $table->dropColumn('calendar_year');
        });
    }
};
