<?php

namespace App\Support;

use App\Services\ExamModeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Free WhatsApp: the message is filled in here and opened with wa.me on the sender's own
 * WhatsApp (phone or WhatsApp Web) — the sender presses Send. No paid API, nothing sent without a person.
 */
class WhatsApp
{
    public const AUDIENCES = ['student' => 'Students', 'lead' => 'Enquiries (CRM)'];
    public const PLACEHOLDERS = [
        'student' => ['{name}', '{enrollment}', '{course}', '{session}', '{centre}', '{portal}', '{fee_due}', '{fees}', '{org}', '{me}'],
        'lead' => ['{name}', '{course}', '{course_in}', '{apply}', '{org}', '{me}'],
    ];
    /** Mobile column per student source (online forms also have a WhatsApp number, used first). */
    public const MOBILE_COLS = [
        'admin' => 'applicant_mobile_no', 'institute' => 'applicant_mobile_no', 'online' => 'online_applicant_mobile_no',
        'old_institute' => 'old_mobile_number', 'old_admin' => 'old_mobile_number', '226_institute' => 'old_mobile_number', '226_admin' => 'old_mobile_number',
    ];

    /** Indian mobile → "91XXXXXXXXXX", anything else → null. */
    public static function number(?string $phone): ?string
    {
        $d = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($d) === 12 && str_starts_with($d, '91')) {
            $d = substr($d, 2);
        } elseif (strlen($d) === 11 && str_starts_with($d, '0')) {
            $d = substr($d, 1);
        }

        return preg_match('/^[6-9]\d{9}$/', $d) ? '91' . $d : null;
    }

    public static function link(string $number, string $text): string
    {
        return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
    }

    public static function fill(string $body, array $vars): string
    {
        $map = [];
        foreach ($vars as $k => $v) {
            $map['{' . $k . '}'] = (string) $v;
        }
        $text = strtr($body, $map);

        return trim(preg_replace('/\{[a-z_]+\}/', '', $text));   // unknown placeholders are dropped
    }

    public static function templates(string $audience)
    {
        return DB::table('wa_templates')->where('audience', $audience)->where('active', true)->orderBy('sort')->orderBy('id')->get();
    }

    public static function senderName(): string
    {
        if ($a = \App\Http\Controllers\ErpCrmController::actor()) {
            return $a['name'] === 'Admin' ? config('organization.name.en') . ' office' : $a['name'];
        }
        $c = \Illuminate\Support\Facades\Auth::guard('center')->user();

        return $c ? trim((string) $c->institute_name) : config('organization.name.en');
    }

    /** Values for a student message, or null when the student is not found. */
    public static function studentVars(string $source, string $enrollment): ?array
    {
        if (!isset(ExamModeService::SOURCES[$source], self::MOBILE_COLS[$source])) {
            return null;
        }
        [$table, $enrollCol, $nameExpr, $instCol] = ExamModeService::SOURCES[$source];
        [$courseCol, $sessionCol] = ExamModeService::COURSE_COLS[$source];
        if (!Schema::hasTable($table)) {
            return null;
        }
        $wa = $source === 'online' ? ', whatsapp_no AS wa' : ', NULL AS wa';
        $r = DB::table($table)->where($enrollCol, $enrollment)
            ->selectRaw("$nameExpr AS name, $instCol AS centre, $courseCol AS course, $sessionCol AS session, " . self::MOBILE_COLS[$source] . " AS mobile$wa")->first();
        if (!$r) {
            return null;
        }

        return ['name' => trim((string) $r->name), 'enrollment' => $enrollment, 'course' => (string) $r->course, 'session' => (string) $r->session, 'centre' => trim((string) $r->centre),
            'portal' => route('Studentlogin'), 'fee_due' => self::feeDue($source, $enrollment), 'fees' => route('my-fees'), 'org' => config('organization.name.en'), 'me' => self::senderName(),
            '_number' => self::number($r->wa) ?? self::number($r->mobile), '_centre' => trim((string) $r->centre)];
    }

    /** " (balance ₹12,000.00, overdue ₹1,000.00)" from the student's fee account, or "" when there is none. */
    public static function feeDue(string $source, string $enrollment): string
    {
        $a = Schema::hasTable('erp_fee_accounts') ? DB::table('erp_fee_accounts')->where('student_source', $source)->where('enrollment_no', $enrollment)->first() : null;
        if (!$a) {
            return '';
        }
        $s = app(\App\Services\FeeService::class)->summary($a);
        if ($s['balance'] < 1) {
            return '';
        }

        return ' (balance ' . \App\Services\FeeService::inr($s['balance']) . ($s['overdue'] > 0 ? ', overdue ' . \App\Services\FeeService::inr($s['overdue']) : '') . ')';
    }

    public static function leadVars(object $lead): array
    {
        $course = trim((string) $lead->course_interest);

        return ['name' => $lead->name, 'course' => $course ?: 'our courses', 'course_in' => $course ? ' (' . $course . ')' : '', 'apply' => route('online-application'),
            'org' => config('organization.name.en'), 'me' => self::senderName(), '_number' => self::number($lead->phone)];
    }

    /** Phone numbers for many students in one query per source: ["source|enrollment" => "91…"]. */
    public static function numbersFor(array $students): array
    {
        $out = [];
        foreach (collect($students)->groupBy('source') as $source => $rows) {
            if (!isset(ExamModeService::SOURCES[$source], self::MOBILE_COLS[$source])) {
                continue;
            }
            [$table, $enrollCol] = ExamModeService::SOURCES[$source];
            $wa = $source === 'online' ? ', whatsapp_no AS wa' : ', NULL AS wa';
            foreach ($rows->pluck('enrollment_no')->chunk(500) as $chunk) {
                foreach (DB::table($table)->whereIn($enrollCol, $chunk->all())->selectRaw("$enrollCol AS e, " . self::MOBILE_COLS[$source] . " AS m$wa")->get() as $r) {
                    $out[$source . '|' . $r->e] = self::number($r->wa) ?? self::number($r->m);
                }
            }
        }

        return $out;
    }

    public static function log(?int $templateId, string $toType, string $toKey, string $number, array $by): void
    {
        DB::table('wa_sends')->insert(['wa_template_id' => $templateId, 'to_type' => $toType, 'to_key' => mb_substr($toKey, 0, 160), 'phone' => $number,
            'by_type' => $by['type'], 'by_id' => isset($by['id']) ? (string) $by['id'] : ($by['centre'] ?? null), 'created_at' => now('UTC')]);
    }
}
