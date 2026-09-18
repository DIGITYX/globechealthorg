<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Document (transcript / marksheet duplicate / certificate duplicate) fees
     * are the SAME for every old-academic course — collapse the per-course
     * table into a single global row (id = 1).
     */
    public function up(): void
    {
        // Keep the first row's values as the global fees before dropping the columns.
        $fees = DB::table('document_fees')->orderBy('id')->first();

        Schema::table('document_fees', function (Blueprint $table) {
            $table->dropUnique('unique_doc_fee_dept_course');
            $table->dropColumn(['department', 'course']);
        });

        if ($fees) {
            // Collapse all existing rows into one global row.
            DB::table('document_fees')->where('id', '!=', $fees->id)->delete();
            DB::table('document_fees')->where('id', $fees->id)->update(['id' => 1]);
        } else {
            DB::table('document_fees')->insert([
                'id'                         => 1,
                'transcript_new_fee'         => 0,
                'transcript_duplicate_fee'   => 0,
                'marksheet_duplicate_fee'    => 0,
                'certificate_duplicate_fee'  => 0,
                'created_at'                 => now(),
                'updated_at'                 => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('document_fees', function (Blueprint $table) {
            $table->string('department')->default('')->after('id');
            $table->string('course')->default('')->after('department');
            $table->unique(['department', 'course'], 'unique_doc_fee_dept_course');
        });

        DB::table('document_fees')->where('id', 1)->update([
            'department' => 'Old Academic',
            'course'     => 'All Courses',
        ]);
    }
};
