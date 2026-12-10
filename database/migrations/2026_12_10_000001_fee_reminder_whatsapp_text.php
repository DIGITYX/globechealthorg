<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The ready WhatsApp "Fee reminder" now says how much is due and links to
 * My Fees (pay online). Only changed while it still has the original text,
 * so a message the office has edited is left alone.
 */
return new class extends Migration
{
    private const OLD = "Namaskar {name} ({enrollment}),\nthis is a reminder from {org} that your fee for {course} is due. Please pay at your centre or in the student portal: {portal}\nIf you have already paid, please ignore this message.";
    private const NEW = "Namaskar {name} ({enrollment}),\nthis is a reminder from {org} that your fee for {course} is due{fee_due}. You can see your fees and pay online here: {fees}\nOr pay at your centre and ask for a receipt. If you have already paid, please ignore this message.";

    public function up(): void
    {
        if (Schema::hasTable('wa_templates')) {
            DB::table('wa_templates')->where('audience', 'student')->where('title', 'Fee reminder')->where('body', self::OLD)->update(['body' => self::NEW, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('wa_templates')) {
            DB::table('wa_templates')->where('audience', 'student')->where('title', 'Fee reminder')->where('body', self::NEW)->update(['body' => self::OLD, 'updated_at' => now()]);
        }
    }
};
