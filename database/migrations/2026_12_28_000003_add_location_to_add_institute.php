<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Structured location for a centre.
 *
 * `institute_address` is one free-text block, so it cannot drive a
 * State -> District picker (the public Affiliated Institutes locator, and the
 * approved-centre picker the rebuild brief asks for). These four columns hold
 * the same place in a form a query can filter on. They start NULL: nothing is
 * parsed out of the existing address text, because a guessed state is a wrong
 * state. The office fills them in from the admin institute form.
 *
 * down() is deliberately empty — dropping a column destroys what the office
 * typed, and this project never deletes data.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('add_institute', function (Blueprint $table) {
            if (!Schema::hasColumn('add_institute', 'institute_state')) {
                $table->string('institute_state')->nullable()->after('institute_address');
            }
            if (!Schema::hasColumn('add_institute', 'institute_district')) {
                $table->string('institute_district')->nullable()->after('institute_state');
            }
            if (!Schema::hasColumn('add_institute', 'institute_city')) {
                $table->string('institute_city')->nullable()->after('institute_district');
            }
            if (!Schema::hasColumn('add_institute', 'institute_pin')) {
                $table->string('institute_pin', 10)->nullable()->after('institute_city');
            }
        });

        // The locator filters on state, then district. Index them together so
        // the public page stays cheap as centres are added.
        if (!$this->hasIndex('add_institute', 'add_institute_state_district_index')) {
            Schema::table('add_institute', function (Blueprint $table) {
                $table->index(['institute_state', 'institute_district'], 'add_institute_state_district_index');
            });
        }
    }

    public function down(): void
    {
        // Intentionally empty: see the class docblock.
    }

    /** MariaDB index lookup that works whether or not doctrine/dbal is installed. */
    private function hasIndex(string $table, string $index): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $index)
            ->exists();
    }
};
