<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Admin Info now also drives the public Contact Us page:
     *
     *  - faqs          : list of {question, answer} shown in the page's FAQ block
     *  - office_hours  : per-day opening times, {monday: {open, close}, ...};
     *                    a day that is missing (or null) is closed. Each day can
     *                    differ, and the page's open/closed badge follows it.
     *
     * Both columns are seeded from the values the design shipped with, so the
     * page looks the same until an admin edits them.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('admin_info', 'faqs')) {
            Schema::table('admin_info', function (Blueprint $table) {
                $table->json('faqs')->nullable()->after('thread');
            });
        }

        if (!Schema::hasColumn('admin_info', 'office_hours')) {
            Schema::table('admin_info', function (Blueprint $table) {
                $table->json('office_hours')->nullable()->after('faqs');
            });
        }

        $info = DB::table('admin_info')->first();
        if (!$info) {
            return;
        }

        $updates = [];

        if (empty($info->faqs)) {
            $updates['faqs'] = json_encode([
                [
                    'question' => 'How do I apply for admission?',
                    'answer' => 'You can apply online through the Online Admission page on our website and track the application with the enrollment verification option.',
                ],
                [
                    'question' => 'How can I become an affiliated study centre?',
                    'answer' => 'Choose "Study Centre Affiliation" in the form above, or call our head office. Our team will share the affiliation process.',
                ],
                [
                    'question' => 'How can I verify a certificate?',
                    'answer' => 'Select "Certificate Verification" in the form and share the certificate details, or use the verification option on the website.',
                ],
            ]);
        }

        if (empty($info->office_hours)) {
            $updates['office_hours'] = json_encode([
                'sunday' => null,
                'monday' => ['open' => '10:00', 'close' => '18:00'],
                'tuesday' => ['open' => '10:00', 'close' => '18:00'],
                'wednesday' => ['open' => '10:00', 'close' => '18:00'],
                'thursday' => ['open' => '10:00', 'close' => '18:00'],
                'friday' => ['open' => '10:00', 'close' => '18:00'],
                'saturday' => ['open' => '10:00', 'close' => '18:00'],
            ]);
        }

        if ($updates) {
            DB::table('admin_info')->where('id', $info->id)->update($updates);
        }
    }

    public function down(): void
    {
        Schema::table('admin_info', function (Blueprint $table) {
            $table->dropColumn(['faqs', 'office_hours']);
        });
    }
};
