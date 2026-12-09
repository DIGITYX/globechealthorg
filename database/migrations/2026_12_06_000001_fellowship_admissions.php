<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fellowship admissions, same three ways in as New Students:
 *  - online (the applicant applies on the website and gives payment details),
 *  - centre (a study centre applies; its wallet is charged the course fee when the admin approves),
 *  - admin (entered by the office, approved at once, no fee).
 * An application waits as "pending"; approval gives the Fellowship ID, certificate number and
 * QR link. Status: pending / active (approved) / rejected / revoked.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fellows', function (Blueprint $t) {
            $t->unsignedInteger('seq')->nullable()->change();
            $t->string('fellow_no', 40)->nullable()->change();
            $t->string('certificate_no', 40)->nullable()->change();
            $t->string('verify_token', 40)->nullable()->change();
            $t->date('conferred_on')->nullable()->change();
            $t->string('place_of_issue', 120)->nullable()->change();
        });
        Schema::table('fellows', function (Blueprint $t) {
            if (!Schema::hasColumn('fellows', 'application_no')) {
                $t->string('application_no', 30)->nullable()->unique()->after('id');
                $t->string('source', 10)->default('admin')->after('application_no');   // online / centre / admin
                $t->unsignedBigInteger('institute_id')->nullable()->after('source');
                $t->string('institute_name', 255)->nullable()->after('institute_id');
                $t->text('address')->nullable()->after('mobile');
                $t->string('qualification', 200)->nullable()->after('designation');
                $t->string('organisation', 200)->nullable()->after('qualification');
                $t->unsignedSmallInteger('experience_years')->nullable()->after('organisation');
                $t->string('cv_document', 255)->nullable()->after('photo');       // fellowship_docs/... (staff only)
                $t->decimal('fee_amount', 10, 2)->nullable()->after('cv_document');
                $t->string('payment_mode', 20)->nullable()->after('fee_amount'); // qr / bank_transfer / wallet / none
                $t->string('payment_ref', 100)->nullable()->after('payment_mode');
                $t->date('payment_date')->nullable()->after('payment_ref');
                $t->string('payment_bank', 255)->nullable()->after('payment_date');
                $t->string('payment_proof', 255)->nullable()->after('payment_bank'); // fellowship_docs/... (staff only)
                $t->unsignedBigInteger('wallet_txn_id')->nullable()->after('payment_proof');
                $t->string('reject_reason', 255)->nullable()->after('revoked_reason');
                $t->timestamp('approved_at')->nullable()->after('reject_reason');
                $t->unsignedBigInteger('approved_by')->nullable()->after('approved_at');
                $t->index(['status', 'source']);
                $t->index(['institute_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('fellows', function (Blueprint $t) {
            $t->dropIndex(['status', 'source']);
            $t->dropIndex(['institute_id']);
            $t->dropUnique(['application_no']);
            $t->dropColumn(['application_no', 'source', 'institute_id', 'institute_name', 'address', 'qualification', 'organisation', 'experience_years',
                'cv_document', 'fee_amount', 'payment_mode', 'payment_ref', 'payment_date', 'payment_bank', 'payment_proof', 'wallet_txn_id',
                'reject_reason', 'approved_at', 'approved_by']);
        });
    }
};
