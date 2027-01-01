<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The public Fellowship application had nowhere to enter academic qualifications
 * and nowhere to upload the certificates — the New Student online admission form
 * has both (its "Academic Qualification" and "Documents & Reference" steps), and
 * the two forms are meant to ask for the same things.
 *
 * The qualification rows are kept as JSON in `academics` rather than as forty
 * columns: a fellowship applicant fills in only the rows that apply to them, and
 * the set differs from a student's. Each row holds the degree, institution,
 * board or university, year, marks and the stored path of its certificate.
 *
 * Nothing is dropped on the way down — the council never deletes data.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fellows')) {
            return;
        }
        Schema::table('fellows', function (Blueprint $t) {
            if (!Schema::hasColumn('fellows', 'academics')) {
                $t->text('academics')->nullable();
            }
            foreach ([
                'registration_no' => 80,
                'registration_council' => 150,
                'experience_document' => 255,
                'professional_document' => 255,
                'reference_through' => 150,
                'reference_contact' => 20,
            ] as $col => $len) {
                if (!Schema::hasColumn('fellows', $col)) {
                    $t->string($col, $len)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        // Deliberately empty: columns are kept so no fellow's details are lost.
    }
};
