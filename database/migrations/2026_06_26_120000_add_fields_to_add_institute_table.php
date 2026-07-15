<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            $table->string('institute_logo')->nullable()->after('institute_code');
            $table->string('institute_phone')->nullable()->unique()->after('institute_logo');
            $table->text('institute_address')->nullable()->after('institute_phone');
            $table->integer('institute_years')->nullable()->unsigned()->after('institute_address');
            $table->string('institute_status')->default('active')->after('institute_years');
        });
    }

    public function down(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            $table->dropColumn(['institute_logo', 'institute_phone', 'institute_address', 'institute_years', 'institute_status']);
        });
    }
};