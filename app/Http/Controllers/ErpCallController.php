<?php

namespace App\Http\Controllers;

use App\Support\AppSecrets;
use App\Support\ExamActor;
use App\Support\LeadService;
use App\Support\Telecalling;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Telecalling inside the CRM (admin or Admission Counsellor): call queue, outcome, scripts, report. */
class ErpCallController extends Controller
{
    private const TZ = Telecalling::TZ;

    public function calls(Request $request)
    {
        $actor = ErpCrmController::actor();
        $queue = Telecalling::queue($actor);
        $skipped = collect(session('call_skip', []));
        $lead = null;
        if ($request->query('lead')) {
            $lead = DB::table('erp_leads')->where('id', (int) $request->query('lead'))->whereNull('institute_id')->first();
        }
        $lead ??= $queue->first(fn ($l) => !$skipped->contains($l->id)) ?? $queue->first();
        $todayStart = Carbon::now(self::TZ)->startOfDay()->utc();
        $mine = DB::table('erp_lead_calls')->where('by_type', $actor['type'])->where('by_id', $actor['id'])->where('created_at', '>=', $todayStart);

        return view('erp.crm.calls', [
            'actor' => $actor, 'queue' => $queue, 'lead' => $lead, 'skipped' => $skipped, 'tz' => self::TZ, 'outcomes' => Telecalling::OUTCOMES,
            'scripts' => $lead ? Telecalling::scripts($lead, $actor['name']) : collect(),
            'history' => $lead ? DB::table('erp_lead_calls')->where('erp_lead_id', $lead->id)->orderByDesc('id')->limit(5)->get() : collect(),
            'today' => ['calls' => (clone $mine)->count(), 'connected' => (clone $mine)->where('connected', true)->count(), 'minutes' => (int) (clone $mine)->sum('minutes')],
            'ownerName' => $lead && $lead->owner_staff_id ? ExamActor::label('staff', $lead->owner_staff_id) : null,
            'autoAssign' => AppSecrets::get('crm_auto_assign') === '1',
        ]);
    }

    public function log(Request $request, int $id)
    {
        $actor = ErpCrmController::actor();
        $lead = DB::table('erp_leads')->where('id', $id)->whereNull('institute_id')->first();
        abort_unless($lead, 404);
        $data = $request->validate([
            'outcome' => ['required', Rule::in(array_keys(Telecalling::OUTCOMES))], 'note' => 'nullable|string|max:1000',
            'minutes' => 'nullable|integer|min:0|max:600', 'followup_local' => 'nullable|date', 'from' => 'nullable|in:queue,lead',
        ], ['outcome.required' => 'Pick what happened on the call.']);
        $followup = !empty($data['followup_local']) ? Carbon::parse($data['followup_local'], self::TZ) : null;
        if ($followup && $followup->lt(now(self::TZ)->subMinutes(5))) {
            return back()->withInput()->withErrors(['followup_local' => 'The next call time is in the past.']);
        }
        if (Telecalling::OUTCOMES[$data['outcome']][4] && !$followup) {
            return back()->withInput()->withErrors(['followup_local' => 'Pick when to call again.']);
        }
        if ($data['outcome'] === 'not_interested' && empty($data['note'])) {
            return back()->withInput()->withErrors(['note' => 'Write why they are not interested (fees, distance, joined elsewhere…).']);
        }
        if (!$lead->owner_staff_id && $actor['type'] === 'staff') {
            DB::table('erp_leads')->where('id', $id)->whereNull('owner_staff_id')->update(['owner_staff_id' => $actor['id']]);
            LeadService::log($id, 'system', 'Taken by ' . $actor['name'] . ' (first call)', $actor);
        }
        $summary = Telecalling::record($lead, $data['outcome'], $data['note'] ?? null, $data['minutes'] ?? null, $followup, $actor);
        session(['call_skip' => collect(session('call_skip', []))->reject(fn ($v) => $v === $id)->values()->all()]);

        return ($data['from'] ?? 'queue') === 'lead'
            ? back()->with('success', 'Call saved: ' . $summary)
            : redirect()->route('erp-calls')->with('success', $lead->name . ': ' . $summary . '. Next one below.');
    }

    public function skip(int $id)
    {
        ErpCrmController::actor();
        session(['call_skip' => collect(session('call_skip', []))->push($id)->unique()->take(-200)->values()->all()]);

        return redirect()->route('erp-calls');
    }

    public function scripts()
    {
        $actor = ErpCrmController::actor();

        return view('erp.crm.scripts', ['actor' => $actor, 'scripts' => DB::table('erp_call_scripts')->orderBy('sort')->orderBy('id')->get(),
            'courses' => DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')->unique()->values(),
            'autoAssign' => AppSecrets::get('crm_auto_assign') === '1',
            'counsellors' => DB::table('staff_members')->where('is_active', true)->where('role', 'counsellor')->count()]);
    }

    public function scriptSave(Request $request, ?int $id = null)
    {
        $actor = $this->adminOnly();
        $data = $request->validate(['title' => 'required|string|max:120', 'course' => 'nullable|string|max:250', 'body' => 'required|string|max:5000',
            'sort' => 'nullable|integer|min:0|max:999', 'active' => 'nullable|boolean']);
        $row = ['title' => $data['title'], 'course' => $data['course'] ?? null, 'body' => $data['body'], 'sort' => $data['sort'] ?? 0, 'active' => (bool) ($data['active'] ?? false), 'updated_at' => now()];
        if ($id) {
            abort_unless(DB::table('erp_call_scripts')->where('id', $id)->update($row) || DB::table('erp_call_scripts')->where('id', $id)->exists(), 404);
        } else {
            $row['active'] = true;
            $id = DB::table('erp_call_scripts')->insertGetId($row + ['created_at' => now()]);
        }
        ExamActor::audit('crm.script_saved', 'call_script:' . $id, []);

        return back()->with('success', 'Script saved.');
    }

    public function scriptDelete(int $id)
    {
        $this->adminOnly();
        DB::table('erp_call_scripts')->where('id', $id)->delete();
        ExamActor::audit('crm.script_deleted', 'call_script:' . $id, []);

        return back()->with('success', 'Script deleted.');
    }

    public function autoAssign(Request $request)
    {
        $actor = $this->adminOnly();
        $on = $request->boolean('on');
        AppSecrets::put('crm_auto_assign', $on ? '1' : null, $actor['id']);
        ExamActor::audit('crm.auto_assign', 'crm', ['on' => $on]);
        $n = 0;
        if ($on && $request->boolean('existing')) {
            foreach (DB::table('erp_leads')->whereNull('institute_id')->whereNull('owner_staff_id')->whereNotIn('stage', ['admitted', 'lost'])->orderBy('id')->limit(500)->pluck('id') as $lid) {
                $n += Telecalling::autoAssign($lid) ? 1 : 0;
            }
        }

        return back()->with('success', $on ? 'New enquiries will now go to counsellors in turn.' . ($n ? " $n waiting enquiry(ies) shared out." : '') : 'Automatic sharing is off.');
    }

    public function report(Request $request)
    {
        $actor = ErpCrmController::actor();
        $to = $this->day($request->query('to')) ?? Carbon::today(self::TZ);
        $from = $this->day($request->query('from')) ?? $to->copy()->startOfMonth();
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }
        [$a, $b] = [$from->copy()->startOfDay()->utc(), $to->copy()->endOfDay()->utc()];
        $calls = DB::table('erp_lead_calls')->whereBetween('erp_lead_calls.created_at', [$a, $b])
            ->when($actor['type'] === 'staff', fn ($q) => $q->where('erp_lead_calls.by_type', 'staff')->where('erp_lead_calls.by_id', $actor['id']));
        $rows = (clone $calls)->selectRaw("by_type, by_id, COUNT(*) calls, SUM(connected) connected, COALESCE(SUM(minutes),0) minutes, COUNT(DISTINCT erp_lead_id) leads,
                SUM(outcome IN ('interested','visit','applied')) positive")->groupBy('by_type', 'by_id')->orderByDesc('calls')->get()
            ->map(function ($r) use ($a, $b) {
                $r->name = ExamActor::label($r->by_type, $r->by_id);
                $r->admitted = $r->by_type === 'staff' ? DB::table('erp_leads')->where('owner_staff_id', $r->by_id)->where('stage', 'admitted')->whereBetween('stage_changed_at', [$a, $b])->count() : null;

                return $r;
            });
        $outcomes = (clone $calls)->selectRaw('outcome, COUNT(*) n')->groupBy('outcome')->pluck('n', 'outcome');
        $byDay = (clone $calls)->get(['created_at', 'connected'])->groupBy(fn ($c) => Carbon::parse($c->created_at, 'UTC')->tz(self::TZ)->toDateString())
            ->map(fn ($g) => ['calls' => $g->count(), 'connected' => $g->where('connected', true)->count()])->sortKeys();
        $pending = DB::table('erp_leads')->whereNull('institute_id')->whereNotIn('stage', ['admitted', 'lost'])->where('next_followup_at', '<', now('UTC'))
            ->when($actor['type'] === 'staff', fn ($q) => $q->where('owner_staff_id', $actor['id']))->count();

        if ($request->query('export') === 'csv') {
            ExamActor::audit('crm.call_report_export', 'crm', ['from' => $from->toDateString(), 'to' => $to->toDateString()]);
            $out = fopen('php://temp', 'w+');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Date (IST)', 'Lead', 'Phone', 'By', 'Outcome', 'Connected', 'Minutes', 'Note']);
            foreach ((clone $calls)->join('erp_leads as l', 'l.id', '=', 'erp_lead_calls.erp_lead_id')->orderBy('erp_lead_calls.id')
                ->get(['erp_lead_calls.*', 'l.name as lead_name', 'l.phone as lead_phone']) as $c) {
                fputcsv($out, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v, [
                    Carbon::parse($c->created_at, 'UTC')->tz(self::TZ)->format('Y-m-d H:i'), $c->lead_name, $c->lead_phone, ExamActor::label($c->by_type, $c->by_id),
                    Telecalling::OUTCOMES[$c->outcome][0] ?? $c->outcome, $c->connected ? 'Yes' : 'No', $c->minutes, $c->note]));
            }
            rewind($out);

            return response(stream_get_contents($out), 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="calls-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv"']);
        }

        return view('erp.crm.call-report', compact('actor', 'rows', 'outcomes', 'byDay', 'pending') + ['from' => $from, 'to' => $to, 'labels' => Telecalling::OUTCOMES]);
    }

    private function adminOnly(): array
    {
        $actor = ErpCrmController::actor();
        abort_unless($actor && $actor['type'] === 'admin', 403, 'Only the admin can change this.');

        return $actor;
    }

    private function day($v): ?Carbon
    {
        try {
            return $v ? Carbon::parse($v, self::TZ)->startOfDay() : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
