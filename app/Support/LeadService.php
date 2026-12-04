<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/**
 * Admission enquiries (CRM): leads from the website contact form and staff
 * entries; one lead per phone number (last 10 digits), every change logged.
 */
class LeadService
{
    public const STAGES = ['new' => 'New', 'contacted' => 'Contacted', 'interested' => 'Interested', 'counselling' => 'Counselling', 'applied' => 'Applied', 'admitted' => 'Admitted', 'lost' => 'Lost'];
    public const SOURCES = ['website' => 'Website', 'walk_in' => 'Walk-in', 'phone' => 'Phone call', 'social' => 'Social media', 'referral' => 'Referral', 'other' => 'Other'];

    public static function phoneKey(?string $phone): string
    {
        return substr(preg_replace('/\D+/', '', (string) $phone), -10);
    }

    public static function findByPhone(string $phone): ?object
    {
        $key = self::phoneKey($phone);
        if (strlen($key) < 10) {
            return null;
        }

        // Compare digits only: "+91 90000 11111" and "9000011111" are the same person.
        return DB::table('erp_leads')->whereNull('institute_id')
            ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', ''), '(', ''), ')', '') LIKE ?", ['%' . $key])
            ->orderByDesc('id')->first();
    }

    /** Website contact message → new lead, or a note on the lead with the same phone. Never breaks the form. */
    public static function fromContactMessage(object $m): void
    {
        try {
            $text = '[' . ($m->topic ?? 'Message') . '] ' . Str::limit((string) $m->message, 900);
            $existing = self::findByPhone((string) $m->phone);
            if ($existing) {
                if (DB::table('erp_lead_activities')->where('erp_lead_id', $existing->id)->where('type', 'system')->where('body', 'like', '%CM-' . $m->id . ')%')->exists()) {
                    return;
                }
                self::log($existing->id, 'system', 'New website message (CM-' . $m->id . '): ' . $text, null);
                if ($existing->stage === 'lost') {
                    DB::table('erp_leads')->where('id', $existing->id)->update(['stage' => 'new', 'stage_changed_at' => now('UTC'), 'updated_at' => now()]);
                }
                return;
            }
            $id = DB::table('erp_leads')->insertGetId([
                'name' => Str::limit(trim((string) $m->name), 250, ''), 'phone' => Str::limit(trim((string) $m->phone), 20, ''), 'email' => $m->email ?: null,
                'source' => 'website', 'source_ref' => 'CM-' . $m->id, 'stage' => 'new', 'stage_changed_at' => now('UTC'),
                'created_at' => $m->created_at ?? now(), 'updated_at' => now(),
            ]);
            self::log($id, 'system', 'Enquiry from the website contact form (CM-' . $m->id . '): ' . $text, null);
            Telecalling::autoAssign($id);
            Notify::roles(['counsellor'], 'New enquiry: ' . trim((string) $m->name), Str::limit($text, 140), route('erp-lead', $id), 'person-rolodex');
            Notify::admin('New enquiry: ' . trim((string) $m->name), Str::limit($text, 140), route('erp-lead', $id), 'person-rolodex');
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** Website messages not yet in the CRM (for the first run and as a safety net). */
    public static function importContactMessages(): int
    {
        $done = DB::table('erp_leads')->where('source_ref', 'like', 'CM-%')->pluck('source_ref')->flip();
        $n = 0;
        foreach (DB::table('contact_messages')->orderBy('id')->get() as $m) {
            if (isset($done['CM-' . $m->id])) {
                continue;
            }
            $before = DB::table('erp_leads')->count();
            self::fromContactMessage($m);
            $n += DB::table('erp_leads')->count() > $before ? 1 : 0;
        }

        return $n;
    }

    public static function log(int $leadId, string $type, ?string $body, ?array $actor): void
    {
        DB::table('erp_lead_activities')->insert(['erp_lead_id' => $leadId, 'type' => $type, 'body' => $body, 'by_type' => $actor['type'] ?? null, 'by_id' => $actor['id'] ?? null, 'created_at' => now('UTC')]);
    }
}
