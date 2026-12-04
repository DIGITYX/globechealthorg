<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Free telecalling inside the CRM: staff call from their own phone (tel: link),
 * then record the outcome here. The outcome moves the stage forward and sets the next follow-up.
 */
class Telecalling
{
    public const TZ = 'Asia/Kolkata';
    public const GIVE_UP_AFTER = 5;   // unanswered calls in a row → shown as "not reachable", closing suggested

    /** key => [label, connected?, stage to move to (forward only) or 'lost', default follow-up (hours) or null, follow-up required?] */
    public const OUTCOMES = [
        'no_answer' => ['No answer', false, null, 3, false],
        'busy' => ['Busy / cut the call', false, null, 1, false],
        'unreachable' => ['Switched off / not reachable', false, null, 24, false],
        'call_back' => ['Asked to call back later', true, 'contacted', null, true],
        'interested' => ['Interested — wants details', true, 'interested', 48, false],
        'visit' => ['Will visit / counselling fixed', true, 'counselling', null, true],
        'applied' => ['Applied / will apply now', true, 'applied', 72, false],
        'not_interested' => ['Not interested', true, 'lost', null, false],
        'wrong_number' => ['Wrong number', false, 'lost', null, false],
    ];

    private const ORDER = ['new' => 0, 'contacted' => 1, 'interested' => 2, 'counselling' => 3, 'applied' => 4, 'admitted' => 5];

    /** Save a call: call log + timeline + counters + stage + follow-up. Returns a short summary. */
    public static function record(object $lead, string $outcome, ?string $note, ?int $minutes, ?Carbon $followup, ?array $actor): string
    {
        [$label, $connected, $stage, $hours] = self::OUTCOMES[$outcome];
        $now = now('UTC');
        $streak = $connected ? 0 : min(255, (int) $lead->no_answer_streak + 1);
        $row = ['call_count' => (int) $lead->call_count + 1, 'no_answer_streak' => $streak, 'last_called_at' => $now, 'last_outcome' => $outcome, 'updated_at' => now()];

        $newStage = $lead->stage;
        if ($stage === 'lost') {
            $newStage = 'lost';
            $row['lost_reason'] = $outcome === 'wrong_number' ? 'Wrong number' : ('Not interested' . ($note ? ': ' . mb_substr($note, 0, 200) : ''));
        } elseif ($stage && (self::ORDER[$stage] ?? 0) > (self::ORDER[$lead->stage] ?? 0) && $lead->stage !== 'lost') {
            $newStage = $stage;
        } elseif ($lead->stage === 'new') {
            $newStage = $connected ? 'contacted' : 'new';
        } elseif ($lead->stage === 'lost' && $connected && $stage) {
            $newStage = $stage;   // a lost lead that is interested again comes back
        }
        if ($newStage !== $lead->stage) {
            $row['stage'] = $newStage;
            $row['stage_changed_at'] = $now;
            if ($newStage !== 'lost') {
                $row['lost_reason'] = null;
            }
        }

        if (in_array($newStage, ['lost', 'admitted'], true)) {
            $row['next_followup_at'] = null;
        } elseif ($followup) {
            $row['next_followup_at'] = $followup->copy()->utc();
        } elseif ($hours !== null) {
            $row['next_followup_at'] = self::workingHours($now->copy()->addHours($hours));
        }

        DB::transaction(function () use ($lead, $outcome, $connected, $minutes, $note, $actor, $now, $row, $label, $newStage) {
            DB::table('erp_lead_calls')->insert(['erp_lead_id' => $lead->id, 'by_type' => $actor['type'] ?? 'system', 'by_id' => $actor['id'] ?? null, 'outcome' => $outcome,
                'connected' => $connected, 'minutes' => $minutes, 'note' => $note, 'created_at' => $now]);
            DB::table('erp_leads')->where('id', $lead->id)->update($row);
            LeadService::log($lead->id, 'call', 'Call: ' . $label . ($minutes ? ' (' . $minutes . ' min)' : '') . ($note ? ' — ' . $note : ''), $actor);
            if ($newStage !== $lead->stage) {
                LeadService::log($lead->id, 'stage', (LeadService::STAGES[$lead->stage] ?? $lead->stage) . ' → ' . (LeadService::STAGES[$newStage] ?? $newStage), $actor);
            }
            if (!empty($row['next_followup_at'])) {
                LeadService::log($lead->id, 'system', 'Next call: ' . Carbon::parse($row['next_followup_at'], 'UTC')->tz(self::TZ)->format('d M Y, h:i A'), $actor);
            }
        });

        return $label . (isset($row['next_followup_at']) && $row['next_followup_at'] ? ' · next call ' . Carbon::parse($row['next_followup_at'], 'UTC')->tz(self::TZ)->format('d M, h:i A') : '');
    }

    /** Move a follow-up time into 9:30 AM – 7:30 PM IST (no calls at night). */
    public static function workingHours(Carbon $utc): Carbon
    {
        $t = $utc->copy()->tz(self::TZ);
        $open = $t->copy()->setTime(9, 30);
        $close = $t->copy()->setTime(19, 30);
        if ($t->lt($open)) {
            $t = $open;
        } elseif ($t->gt($close)) {
            $t = $open->addDay();
        }

        return $t->utc();
    }

    /** Leads to call now for this actor: overdue, due today, then new never-called. */
    public static function queue(array $actor, int $limit = 50)
    {
        $now = now('UTC');
        $endToday = Carbon::now(self::TZ)->endOfDay()->utc();

        return DB::table('erp_leads')->whereNull('institute_id')->whereNotIn('stage', ['admitted', 'lost'])
            ->when($actor['type'] === 'staff', fn ($q) => $q->where(fn ($w) => $w->where('owner_staff_id', $actor['id'])->orWhereNull('owner_staff_id')))
            ->where(fn ($w) => $w->where('next_followup_at', '<=', $endToday)->orWhere(fn ($x) => $x->whereNull('next_followup_at')->where('call_count', 0)))
            ->selectRaw('erp_leads.*, CASE WHEN next_followup_at < ? THEN 0 WHEN next_followup_at IS NOT NULL THEN 1 ELSE 2 END AS bucket', [$now])
            ->orderBy('bucket')->orderByRaw('no_answer_streak >= ?', [self::GIVE_UP_AFTER])->orderBy('next_followup_at')->orderBy('id')
            ->limit($limit)->get();
    }

    /** Scripts for this lead: ones for its course first, then general ones. {name} {course} {org} {me} are filled in. */
    public static function scripts(object $lead, string $me)
    {
        $course = trim((string) $lead->course_interest);

        return DB::table('erp_call_scripts')->where('active', true)
            ->where(fn ($q) => $q->whereNull('course')->orWhere('course', '')->when($course !== '', fn ($w) => $w->orWhere('course', $course)))
            ->orderByRaw("(course IS NULL OR course = '')")->orderBy('sort')->orderBy('id')->get()
            ->map(function ($s) use ($lead, $course, $me) {
                $s->text = strtr($s->body, ['{name}' => $lead->name, '{course}' => $course ?: 'our courses', '{org}' => config('organization.name.en'), '{me}' => $me]);

                return $s;
            });
    }

    /** New lead without an owner → active counsellor with the fewest open leads (if turned on). */
    public static function autoAssign(int $leadId): ?int
    {
        try {
            if (AppSecrets::get('crm_auto_assign') !== '1') {
                return null;
            }
            $lead = DB::table('erp_leads')->where('id', $leadId)->first();
            if (!$lead || $lead->owner_staff_id) {
                return null;
            }
            $pick = DB::table('staff_members as s')->where('s.is_active', true)->where('s.role', 'counsellor')
                ->leftJoin('erp_leads as l', fn ($j) => $j->on('l.owner_staff_id', '=', 's.id')->whereNotIn('l.stage', ['admitted', 'lost']))
                ->groupBy('s.id', 's.name')->selectRaw('s.id, s.name, COUNT(l.id) AS n')->orderBy('n')->orderBy('s.id')->first();
            if (!$pick) {
                return null;
            }
            DB::table('erp_leads')->where('id', $leadId)->whereNull('owner_staff_id')->update(['owner_staff_id' => $pick->id, 'updated_at' => now()]);
            LeadService::log($leadId, 'system', 'Assigned automatically to ' . $pick->name, null);
            Notify::staff((int) $pick->id, 'New enquiry for you: ' . $lead->name, ($lead->course_interest ?: 'Admission enquiry') . ' — call them today.', route('erp-calls', ['lead' => $leadId]), 'telephone');

            return (int) $pick->id;
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    /** 9:15 AM: tell each counsellor (and the admin) how many calls are due today. */
    public static function morningReminder(): int
    {
        $endToday = Carbon::now(self::TZ)->endOfDay()->utc();
        $due = DB::table('erp_leads')->whereNull('institute_id')->whereNotIn('stage', ['admitted', 'lost'])
            ->where(fn ($w) => $w->where('next_followup_at', '<=', $endToday)->orWhere(fn ($x) => $x->whereNull('next_followup_at')->where('call_count', 0)))
            ->selectRaw('owner_staff_id, COUNT(*) n')->groupBy('owner_staff_id')->pluck('n', 'owner_staff_id');
        $sent = 0;
        $active = DB::table('staff_members')->where('is_active', true)->where('role', 'counsellor')->pluck('id')->flip();
        foreach ($due as $owner => $n) {
            if ($owner && isset($active[$owner])) {
                Notify::staff((int) $owner, $n . ' call(s) to make today', 'Open the call queue and go one by one.', route('erp-calls'), 'telephone');
                $sent++;
            }
        }
        $total = $due->sum();
        if ($total > 0) {
            Notify::admin($total . ' enquiry call(s) due today', ($due[''] ?? 0) . ' of them have no counsellor.', route('admindashboard') . '#open=' . rawurlencode(parse_url(route('erp-calls'), PHP_URL_PATH)), 'telephone');
            $sent++;
        }

        return $sent;
    }
}
