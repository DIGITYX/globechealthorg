<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Online admission academic details — Master block (Level 5)
        Schema::table('admission_academicdetails', function (Blueprint $table) {
            if (!Schema::hasColumn('admission_academicdetails', 'master_board_council')) {
                $table->string('master_board_council')->nullable()->after('diploma_board_council');
            }
            if (!Schema::hasColumn('admission_academicdetails', 'master_percentage')) {
                $table->decimal('master_percentage', 5, 2)->nullable()->after('master_board_council');
            }
            if (!Schema::hasColumn('admission_academicdetails', 'master')) {
                $table->string('master')->nullable()->after('master_percentage');
            }
        });

        // Admin / Institute new student PG details — Master block (Level 5)
        Schema::table('student_academic_pg_details', function (Blueprint $table) {
            if (!Schema::hasColumn('student_academic_pg_details', 'masterinstitution')) {
                $table->string('masterinstitution')->nullable()->after('professionalsupporteddocument');
            }
            if (!Schema::hasColumn('student_academic_pg_details', 'masterboard')) {
                $table->string('masterboard')->nullable()->after('masterinstitution');
            }
            if (!Schema::hasColumn('student_academic_pg_details', 'masterfullmarks')) {
                $table->unsignedInteger('masterfullmarks')->nullable()->after('masterboard');
            }
            if (!Schema::hasColumn('student_academic_pg_details', 'mastermarksobtained')) {
                $table->unsignedInteger('mastermarksobtained')->nullable()->after('masterfullmarks');
            }
            if (!Schema::hasColumn('student_academic_pg_details', 'mastersupporteddocument')) {
                $table->string('mastersupporteddocument')->nullable()->after('mastermarksobtained');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admission_academicdetails', function (Blueprint $table) {
            $table->dropColumn(['master_board_council', 'master_percentage', 'master']);
        });

        Schema::table('student_academic_pg_details', function (Blueprint $table) {
            $table->dropColumn(['masterinstitution', 'masterboard', 'masterfullmarks', 'mastermarksobtained', 'mastersupporteddocument']);
        });
    }
};
