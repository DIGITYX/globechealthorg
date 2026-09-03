<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Document (transcript / marksheet duplicate / certificate duplicate) fees,
     * configured per old-academic course — mirrors the old center fee module.
     */
    public function up(): void
    {
        Schema::create('document_fees', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('course');
            $table->decimal('transcript_new_fee', 10, 2)->unsigned()->default(0);
            $table->decimal('transcript_duplicate_fee', 10, 2)->unsigned()->default(0);
            $table->decimal('marksheet_duplicate_fee', 10, 2)->unsigned()->default(0);
            $table->decimal('certificate_duplicate_fee', 10, 2)->unsigned()->default(0);
            $table->timestamps();

            $table->unique(['department', 'course'], 'unique_doc_fee_dept_course');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_fees');
    }
};
