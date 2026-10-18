<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The "Last Qualification" selected in the admission form was posted along
     * with the academic details but never stored anywhere, so the institute's
     * edit modal came up with an empty qualification and could not tell which
     * academic sections (10th / 12th / graduation) the student's record needs.
     *
     * It is kept on the academic row — the record the admission form writes and
     * the edit modal already reads — rather than on admission_academicdetails,
     * whose application_no is foreign-keyed to online applications and therefore
     * cannot hold institute-created students.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('studentacademicdetails', 'last_qualification')) {
            Schema::table('studentacademicdetails', function (Blueprint $table) {
                $table->string('last_qualification')->nullable()->after('student_enrollment_no_one');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('studentacademicdetails', 'last_qualification')) {
            Schema::table('studentacademicdetails', function (Blueprint $table) {
                $table->dropColumn('last_qualification');
            });
        }
    }
};
