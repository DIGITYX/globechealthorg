<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('passout_students', function (Blueprint $table) {
            if (!Schema::hasColumn('passout_students', 'institute_id')) {
                $table->unsignedBigInteger('institute_id')->nullable()->after('institute_name');
                $table->foreign('institute_id')->references('id')->on('add_institute')->onDelete('set null');
            }
            if (!Schema::hasColumn('passout_students', 'requested_by')) {
                $table->enum('requested_by', ['admin', 'institute'])->nullable()->after('institute_id');
            }
            if (!Schema::hasColumn('passout_students', 'requested_by_id')) {
                $table->unsignedBigInteger('requested_by_id')->nullable()->after('requested_by');
            }
            if (!Schema::hasColumn('passout_students', 'approved_by')) {
                $table->unsignedBigInteger('approved_by')->nullable()->after('status');
                $table->foreign('approved_by')->references('id')->on('admins_credentials')->onDelete('set null');
            }
            if (!Schema::hasColumn('passout_students', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('passout_students', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('rejected_reason');
            }
            if (!Schema::hasColumn('passout_students', 'total_marks')) {
                $table->decimal('total_marks', 8, 2)->nullable()->after('rejected_at');
            }
            if (!Schema::hasColumn('passout_students', 'obtained_marks')) {
                $table->decimal('obtained_marks', 8, 2)->nullable()->after('total_marks');
            }
            if (!Schema::hasColumn('passout_students', 'percentage')) {
                $table->decimal('percentage', 5, 2)->nullable()->after('obtained_marks');
            }
            if (!Schema::hasColumn('passout_students', 'division')) {
                $table->string('division')->nullable()->after('percentage');
            }
            if (!Schema::hasColumn('passout_students', 'result')) {
                $table->enum('result', ['Pass', 'Fail'])->nullable()->after('division');
            }
            if (!Schema::hasColumn('passout_students', 'passout_year')) {
                $table->year('passout_year')->nullable()->after('result');
            }
        });
    }

    public function down(): void
    {
        Schema::table('passout_students', function (Blueprint $table) {
            // Drop foreign keys first (required before dropping the columns)
            $table->dropForeign(['institute_id']);
            $table->dropForeign(['approved_by']);

            // Then drop all columns
            $columns = [
                'passout_year', 'result', 'division', 'percentage',
                'obtained_marks', 'total_marks', 'rejected_at', 'approved_at',
                'approved_by', 'requested_by_id', 'requested_by', 'institute_id',
            ];
            foreach ($columns as $col) {
                if (Schema::hasColumn('passout_students', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
