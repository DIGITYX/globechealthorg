<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            $table->string('head_name')->nullable()->after('center_fee_type');
            $table->string('head_aadhaar')->nullable()->after('head_name');
            $table->string('head_pan')->nullable()->after('head_aadhaar');
            $table->string('head_document')->nullable()->after('head_pan');
            $table->string('head_pic')->nullable()->after('head_document');
            $table->string('head_position')->nullable()->after('head_pic');
        });
    }

    public function down(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            $table->dropColumn(['head_name', 'head_aadhaar', 'head_pan', 'head_document', 'head_pic', 'head_position']);
        });
    }
};
