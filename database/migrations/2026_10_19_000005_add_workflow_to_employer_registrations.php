<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Employer registration now runs a pending → approved / rejected flow:
     *
     *  - reference      : the application number the employer receives on submit
     *  - employer_id    : the ID number generated when an admin approves
     *  - review_note    : admin remark saved with the decision
     *  - approved_at / rejected_at : when the decision was taken
     *
     * Older rows used "new"/"reviewing" for the same pending state, so they
     * are folded into "pending" here.
     */
    public function up(): void
    {
        if (!Schema::hasTable('employer_registrations')) {
            return;
        }

        Schema::table('employer_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('employer_registrations', 'employer_id')) {
                $table->string('employer_id', 40)->nullable()->unique()->after('reference');
            }
            if (!Schema::hasColumn('employer_registrations', 'review_note')) {
                $table->text('review_note')->nullable()->after('admin_note');
            }
            if (!Schema::hasColumn('employer_registrations', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('review_note');
            }
            if (!Schema::hasColumn('employer_registrations', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_at');
            }
        });

        DB::table('employer_registrations')
            ->whereIn('status', ['new', 'reviewing'])
            ->update(['status' => 'pending']);
    }

    public function down(): void
    {
        if (!Schema::hasTable('employer_registrations')) {
            return;
        }

        Schema::table('employer_registrations', function (Blueprint $table) {
            foreach (['employer_id', 'review_note', 'approved_at', 'rejected_at'] as $column) {
                if (Schema::hasColumn('employer_registrations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
