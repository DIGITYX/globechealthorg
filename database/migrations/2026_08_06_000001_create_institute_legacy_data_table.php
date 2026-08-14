<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Archive for legacy fields imported from clg_centerlist.sql that have no
     * column in add_institute (barcode_serial_no, new_serial_no, affiliation_no,
     * renewal dates, etc.). Only the 3 imported institutes use this table; new
     * institutes are created through the normal project flow and never write here.
     */
    public function up(): void
    {
        Schema::create('institute_legacy_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id');
            $table->string('field_type'); // barcode_serial_no | new_serial_no | affiliation_no | ...
            $table->string('value');
            $table->timestamps();

            $table->foreign('institute_id')
                ->references('id')
                ->on('add_institute')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institute_legacy_data');
    }
};
