<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add lifetime roll_no to all three student tables
        Schema::table('studentpersonaldetails', function (Blueprint $table) {
            $table->string('roll_no', 15)->nullable()->unique()->after('applicant_enrollment_no');
        });
        Schema::table('institutestudentpersonaldetails', function (Blueprint $table) {
            $table->string('roll_no', 15)->nullable()->unique()->after('applicant_enrollment_no');
        });
        Schema::table('online_applications', function (Blueprint $table) {
            $table->string('roll_no', 15)->nullable()->unique()->after('online_applicant_enrollment_no');
        });

        // Reference copy on admit_cards
        Schema::table('admit_cards', function (Blueprint $table) {
            $table->string('roll_no', 15)->nullable()->after('student_id');
        });
    }

    public function down(): void
    {
        Schema::table('studentpersonaldetails', fn($t) => $t->dropColumn('roll_no'));
        Schema::table('institutestudentpersonaldetails', fn($t) => $t->dropColumn('roll_no'));
        Schema::table('online_applications', fn($t) => $t->dropColumn('roll_no'));
        Schema::table('admit_cards', fn($t) => $t->dropColumn('roll_no'));
    }
};
