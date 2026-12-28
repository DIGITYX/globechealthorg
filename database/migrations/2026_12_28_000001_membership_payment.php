<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membership payment: a settings store for the fees, and the payment details an
 * applicant gives when they pay.
 *
 * Fees are not hard-coded anywhere here on purpose. No membership fee exists in
 * the codebase, the config or the database, and the eight categories will not
 * share one amount, so the office enters them under Membership → membership
 * settings. Until a category has a fee, the payment step stays hidden and the
 * form behaves exactly as it does today.
 *
 * Payment follows the Fellowship and Portal Activation pattern - UPI/QR or bank
 * transfer, with a screenshot or receipt - because that is the only payment path
 * configured on this installation; Razorpay has no keys set.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('membership_settings')) {
            Schema::create('membership_settings', function (Blueprint $t) {
                $t->string('key', 60)->primary();
                $t->text('value')->nullable();
                $t->timestamps();
            });
        }

        Schema::table('membership_submissions', function (Blueprint $t) {
            // All nullable: every existing row keeps working untouched, and an
            // application made while no fee is set simply has none of these.
            if (!Schema::hasColumn('membership_submissions', 'payment_required')) {
                $t->boolean('payment_required')->default(false)->after('status');
            }
            if (!Schema::hasColumn('membership_submissions', 'payment_amount')) {
                $t->decimal('payment_amount', 10, 2)->nullable()->after('payment_required');
            }
            if (!Schema::hasColumn('membership_submissions', 'payment_mode')) {
                $t->string('payment_mode', 20)->nullable()->after('payment_amount');
            }
            if (!Schema::hasColumn('membership_submissions', 'payment_reference')) {
                $t->string('payment_reference', 100)->nullable()->after('payment_mode');
            }
            if (!Schema::hasColumn('membership_submissions', 'payment_bank')) {
                $t->string('payment_bank', 255)->nullable()->after('payment_reference');
            }
            if (!Schema::hasColumn('membership_submissions', 'payment_date')) {
                $t->date('payment_date')->nullable()->after('payment_bank');
            }
            if (!Schema::hasColumn('membership_submissions', 'payment_screenshot')) {
                $t->string('payment_screenshot', 255)->nullable()->after('payment_date');
            }
            if (!Schema::hasColumn('membership_submissions', 'payment_verified_at')) {
                $t->timestamp('payment_verified_at')->nullable()->after('payment_screenshot');
            }
        });
    }

    /**
     * Deliberately empty. Standing instruction on this project: nothing is ever
     * dropped or deleted - mistakes are corrected in place. Rolling this back
     * would destroy recorded payments, so it does nothing.
     */
    public function down(): void
    {
    }
};
