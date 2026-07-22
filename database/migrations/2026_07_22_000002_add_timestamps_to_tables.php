<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add missing timestamp columns to tables that have $timestamps = false
     * because the columns were never created.
     */
    public function up(): void
    {
        // wallet_transactions: has created_at, missing updated_at
        if (Schema::hasTable('wallet_transactions') && !Schema::hasColumn('wallet_transactions', 'updated_at')) {
            Schema::table('wallet_transactions', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            });
        }

        // audit_logs: has created_at, missing updated_at
        if (Schema::hasTable('audit_logs') && !Schema::hasColumn('audit_logs', 'updated_at')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            });
        }

        // institute_renewal_requests: missing both
        if (Schema::hasTable('institute_renewal_requests') && !Schema::hasColumn('institute_renewal_requests', 'created_at')) {
            Schema::table('institute_renewal_requests', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
            });
        }

        // passout_document_access_logs: missing both
        if (Schema::hasTable('passout_document_access_logs') && !Schema::hasColumn('passout_document_access_logs', 'created_at')) {
            Schema::table('passout_document_access_logs', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
            });
        }

        // wallet_credit_requests: missing both
        if (Schema::hasTable('wallet_credit_requests') && !Schema::hasColumn('wallet_credit_requests', 'created_at')) {
            Schema::table('wallet_credit_requests', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropColumn('updated_at');
        });
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropColumn('updated_at');
        });
        Schema::table('institute_renewal_requests', function (Blueprint $table) {
            if (Schema::hasColumn('institute_renewal_requests', 'created_at')) {
                $table->dropColumn(['created_at', 'updated_at']);
            }
        });
        Schema::table('passout_document_access_logs', function (Blueprint $table) {
            if (Schema::hasColumn('passout_document_access_logs', 'created_at')) {
                $table->dropColumn(['created_at', 'updated_at']);
            }
        });
        Schema::table('wallet_credit_requests', function (Blueprint $table) {
            if (Schema::hasColumn('wallet_credit_requests', 'created_at')) {
                $table->dropColumn(['created_at', 'updated_at']);
            }
        });
    }
};
