<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('create_courses', function (Blueprint $table) {
            $table->longText('programme_overview')->nullable()->after('academic_total_fees');
            $table->longText('programme_objectives')->nullable()->after('programme_overview');
            $table->longText('learning_outcomes')->nullable()->after('programme_objectives');
            $table->longText('career_opportunities')->nullable()->after('learning_outcomes');
            $table->longText('employment_sectors')->nullable()->after('career_opportunities');
        });
    }

    public function down(): void
    {
        Schema::table('create_courses', function (Blueprint $table) {
            $table->dropColumn([
                'programme_overview',
                'programme_objectives',
                'learning_outcomes',
                'career_opportunities',
                'employment_sectors',
            ]);
        });
    }
};
