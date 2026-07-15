<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admission_academicdetails', function (Blueprint $table) {
            if (!Schema::hasColumn('admission_academicdetails', 'class_tenth_board_council')) {
                $table->string('class_tenth_board_council')->nullable()->after('class_tenth_percentage');
            }
            if (!Schema::hasColumn('admission_academicdetails', 'class_twelveth_board_council')) {
                $table->string('class_twelveth_board_council')->nullable()->after('class_twelveth_percentage');
            }
            if (!Schema::hasColumn('admission_academicdetails', 'diploma_board_council')) {
                $table->string('diploma_board_council')->nullable()->after('diploma_percentage');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admission_academicdetails', function (Blueprint $table) {
            if (Schema::hasColumn('admission_academicdetails', 'class_tenth_board_council')) {
                $table->dropColumn('class_tenth_board_council');
            }
            if (Schema::hasColumn('admission_academicdetails', 'class_twelveth_board_council')) {
                $table->dropColumn('class_twelveth_board_council');
            }
            if (Schema::hasColumn('admission_academicdetails', 'diploma_board_council')) {
                $table->dropColumn('diploma_board_council');
            }
        });
    }
};
