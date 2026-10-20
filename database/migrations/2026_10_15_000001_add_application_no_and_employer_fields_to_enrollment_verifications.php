<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Enrollment verification flow update:
     *  - the applicant now receives an APPLICATION NUMBER at submit time,
     *  - the REFERENCE NUMBER is issued only when the admin approves,
     *  - private / government employers must supply their organisation + designation.
     */
    public function up(): void
    {
        Schema::table('enrollment_verifications', function (Blueprint $table) {
            // Application number generated on form submit (e.g. EVA1234567).
            $table->string('application_no', 20)->nullable()->unique()->after('id');
            // Private / government employer details.
            $table->string('organisation_name')->nullable()->after('relationship');
            $table->string('designation')->nullable()->after('organisation_name');
        });

        // ref_no is now issued on admin approval, so it must allow NULL until then.
        Schema::table('enrollment_verifications', function (Blueprint $table) {
            $table->string('ref_no', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('enrollment_verifications', function (Blueprint $table) {
            $table->dropUnique(['application_no']);
            $table->dropColumn(['application_no', 'organisation_name', 'designation']);
        });

        Schema::table('enrollment_verifications', function (Blueprint $table) {
            $table->string('ref_no', 20)->nullable(false)->change();
        });
    }
};
