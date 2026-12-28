<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Separate "needs a study centre" from "show to institutes".
 *
 * `is_visible` was doing three unrelated jobs at once:
 *   1. which departments a centre may add students to,
 *   2. whether the Study Centre field shows (and is required) on the
 *      Online Admission form and the admin add-student form,
 *   3. whether an enrollment number is generated on approval.
 *
 * Fellowship is awarded online and has no study centre, but it must stay
 * visible to institutes, so job 2 needs a flag of its own.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('create_department', 'requires_centre')) {
            Schema::table('create_department', function (Blueprint $table) {
                $table->boolean('requires_centre')->default(true)->after('is_visible');
            });
        }

        // Start from today's behaviour: whatever is_visible said, requires_centre
        // now says, so nothing changes for existing departments...
        DB::table('create_department')->update([
            'requires_centre' => DB::raw('is_visible'),
        ]);

        // ...except Fellowship, which is online and asks for no study centre.
        DB::table('create_department')
            ->where('academic_department_name', 'like', '%Fellowship%')
            ->update(['requires_centre' => 0]);
    }

    public function down(): void
    {
        // Deliberately empty. Nothing is ever dropped on this project; the
        // column is additive and harmless if the code is rolled back.
    }
};
