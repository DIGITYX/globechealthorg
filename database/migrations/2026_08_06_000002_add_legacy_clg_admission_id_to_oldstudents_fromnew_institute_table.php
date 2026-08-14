<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Back-link from an imported legacy student (oldstudents_fromnew_institute)
     * to its source row in clg_admission_old. Imported rows are always
     * identifiable — cleanup (--clean) and the "Legacy" badge depend on this.
     */
    public function up(): void
    {
        if (Schema::hasColumn('oldstudents_fromnew_institute', 'legacy_clg_admission_id')) {
            return;
        }

        Schema::table('oldstudents_fromnew_institute', function (Blueprint $table) {
            $table->unsignedBigInteger('legacy_clg_admission_id')->nullable()->after('status');
            $table->index('legacy_clg_admission_id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('oldstudents_fromnew_institute', 'legacy_clg_admission_id')) {
            Schema::table('oldstudents_fromnew_institute', function (Blueprint $table) {
                $table->dropIndex(['legacy_clg_admission_id']);
                $table->dropColumn('legacy_clg_admission_id');
            });
        }
    }
};
