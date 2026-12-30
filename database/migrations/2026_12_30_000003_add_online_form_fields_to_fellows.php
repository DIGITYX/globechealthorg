<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bring the Fellowship application in line with the New Student online admission
 * form, which asks for parentage, community, a structured postal address, a
 * signature and an Aadhaar copy. Without these the two public forms asked for
 * very different things.
 *
 * Aadhaar: only the last four digits are kept (aadhaar_last4), per the council's
 * own rule; the uploaded copy stays on the staff-only document path.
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
            foreach ([
                'father_name' => 150, 'mother_name' => 150,
                'marital_status' => 20, 'caste' => 20, 'religion' => 30, 'nationality' => 40,
                'physically_challenged' => 5, 'blood_group' => 5, 'aadhaar_last4' => 4,
                'whatsapp' => 20,
                'village' => 150, 'post_office' => 150, 'district' => 100, 'city' => 100, 'state' => 100, 'pin_code' => 10,
                'signature' => 255, 'aadhaar_doc' => 255,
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
