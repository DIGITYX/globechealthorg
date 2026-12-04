<?php

namespace App\Http\Controllers;

use App\Support\ExamActor;
use App\Support\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * ERP — admission enquiries (admin or Admission Counsellor): pipeline,
 * follow-ups, activity timeline, quick contact links, CSV.
 */
class ErpCrmController extends Controller
{
    private const TZ = 'Asia/Kolkata';

    public static function actor(): ?array
    {
        $staff = Auth::guard('staff')->user();
        if ($staff && $staff->is_active && $staff->role === 'counsellor') {
            return ['type' => 'staff', 'id' => (int) $staff->id, 'name' => $staff->name];
        }
        $admin = Auth::guard('admin')->user();

        return $admin ? ['type' => 'admin', 'id' => (int) $admin->getAuthIdentifier(), 'name' => 'Admin'] : null;
    }

    public function index(Request $request)
    {
        $f = $request->validate(['stage' => 'nullable|string|max:20', 'source' => 'nullable|string|max:20', 'owner' => 'nullable|string|max:10', 'due' => 'nullable|in:today,overdue', 'q' => 'nullable|string|max:100']);
        $now = Carbon::now('UTC');
        $endToday = Carbon::now(self::TZ)->endOfDay()->utc();
        $base = DB::table('erp_leads')->whereNull('institute_id');
        $q = (clone $base)
            ->when($f['stage'] ?? null, fn ($w, $v) => $v === 'open' ? $w->whereNotIn('stage', ['admitted', 'lost']) : $w->where('stage', $v))
            ->when($f['source'] ?? null, fn ($w, $v) => $w->where('source', $v))
            ->when(($f['owner'] ?? '') === 'me', fn ($w) => $w->where('owner_staff_id', self::actor()['type'] === 'staff' ? self::actor()['id'] : -1))
            ->when(($f['owner'] ?? '') === 'none', fn ($w) => $w->whereNull('owner_staff_id'))
            ->when(($f['due'] ?? '') === 'today', fn ($w) => $w->whereBetween('next_followup_at', [$now, $endToday]))
            ->when(($f['due'] ?? '') === 'overdue', fn ($w) => $w->where('next_followup_at', '<', $now)->whereNotIn('stage', ['admitted', 'lost']))
            ->when($f['q'] ?? null, fn ($w, $v) => $w->where(fn ($x) => $x->where('name', 'like', "%$v%")->orWhere('phone', 'like', "%$v%")->orWhere('email', 'like', "%$v%")->orWhere('course_interest', 'like', "%$v%")));

        if ($request->query('csv')) {
            $out = fopen('php://temp', 'w+');
            fputcsv($out, ['Name', 'Phone', 'Email', 'Course', 'City', 'Source', 'Stage', 'Next follow-up (IST)', 'Created (IST)']);
            foreach ((clone $q)->orderByDesc('id')->get() as $l) {
                fputcsv($out, [$l->name, $l->phone, $l->email, $l->course_interest, $l->city, LeadService::SOURCES[$l->source] ?? $l->source, LeadService::STAGES[$l->stage] ?? $l->stage,
                    $l->next_followup_at ? Carbon::parse($l->next_followup_at, 'UTC')->tz(self::TZ)->format('Y-m-d H:i') : '', Carbon::parse($l->created_at)->format('Y-m-d H:i')]);
            }
            rewind($out);

            return response(stream_get_contents($out), 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="enquiries-' . date('Y-m-d') . '.csv"']);
        }

        $leads = (clone $q)->leftJoin('staff_members as s', 's.id', '=', 'erp_leads.owner_staff_id')
            ->select('erp_leads.*', 's.name as owner_name')
            ->orderByRaw('erp_leads.next_followup_at IS NULL')->orderBy('erp_leads.next_followup_at')->orderByDesc('erp_leads.id')->paginate(30)->withQueryString();
        $monthStart = Carbon::now(self::TZ)->startOfMonth()->utc();
        $kpi = [
            'new_today' => (clone $base)->where('created_at', '>=', Carbon::now(self::TZ)->startOfDay()->utc())->count(),
            'due_today' => (clone $base)->whereBetween('next_followup_at', [$now, $endToday])->count(),
            'overdue' => (clone $base)->where('next_followup_at', '<', $now)->whereNotIn('stage', ['admitted', 'lost'])->count(),
            'open' => (clone $base)->whereNotIn('stage', ['admitted', 'lost'])->count(),
            'admitted_month' => (clone $base)->where('stage', 'admitted')->where('stage_changed_at', '>=', $monthStart)->count(),
            'leads_month' => (clone $base)->where('created_at', '>=', $monthStart)->count(),
        ];
        $stageCounts = (clone $base)->select('stage', DB::raw('COUNT(*) n'))->groupBy('stage')->pluck('n', 'stage');
        $courses = DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name');

        return view('erp.crm.index', ['actor' => self::actor(), 'leads' => $leads, 'f' => $f, 'kpi' => $kpi, 'stageCounts' => $stageCounts, 'courses' => $courses, 'tz' => self::TZ,
            'unimported' => DB::table('contact_messages')->count() - DB::table('erp_leads')->where('source_ref', 'like', 'CM-%')->count()]);
    }

    public function store(Request $request)
    {
        $actor = self::actor();
        $data = $request->validate([
            'name' => 'required|string|min:2|max:250', 'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,16}$/'], 'email' => 'nullable|email|max:250',
            'course_interest' => 'nullable|string|max:250', 'city' => 'nullable|string|max:120', 'source' => ['required', Rule::in(array_keys(LeadService::SOURCES))],
            'note' => 'nullable|string|max:2000',
        ], ['phone.regex' => 'Enter a valid phone number.']);
        if ($dup = LeadService::findByPhone($data['phone'])) {
            LeadService::log($dup->id, 'note', 'Enquired again (' . (LeadService::SOURCES[$data['source']] ?? $data['source']) . ')' . (!empty($data['note']) ? ': ' . $data['note'] : ''), $actor);
            return redirect()->route('erp-lead', $dup->id)->with('success', 'This phone number is already a lead — the enquiry was added to its timeline.');
        }
        $note = $data['note'] ?? null;
        unset($data['note']);
        $id = DB::table('erp_leads')->insertGetId($data + ['stage' => 'new', 'stage_changed_at' => now('UTC'), 'owner_staff_id' => $actor['type'] === 'staff' ? $actor['id'] : null, 'created_at' => now(), 'updated_at' => now()]);
        LeadService::log($id, 'system', 'Lead added by ' . $actor['name'] . ($note ? ': ' . $note : ''), $actor);
        \App\Support\Telecalling::autoAssign($id);

        return redirect()->route('erp-lead', $id)->with('success', 'Lead added.');
    }

    public function show(int $id)
    {
        $lead = $this->find($id);
        $acts = DB::table('erp_lead_activities')->where('erp_lead_id', $id)->orderByDesc('id')->get();
        $counsellors = DB::table('staff_members')->where('is_active', true)->where('role', 'counsellor')->orderBy('name')->get(['id', 'name']);

        return view('erp.crm.show', ['actor' => self::actor(), 'l' => $lead, 'acts' => $acts, 'counsellors' => $counsellors, 'tz' => self::TZ,
            'courses' => DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')]);
    }

    public function update(Request $request, int $id)
    {
        $actor = self::actor();
        $lead = $this->find($id);
        $data = $request->validate([
            'stage' => ['required', Rule::in(array_keys(LeadService::STAGES))], 'lost_reason' => 'nullable|required_if:stage,lost|string|max:250',
            'admitted_enrollment' => 'nullable|string|max:100', 'owner_staff_id' => 'nullable|integer|exists:staff_members,id',
            'followup_local' => 'nullable|date', 'course_interest' => 'nullable|string|max:250', 'city' => 'nullable|string|max:120', 'email' => 'nullable|email|max:250',
        ], ['lost_reason.required_if' => 'Say why the lead was lost.']);
        $row = [
            'stage' => $data['stage'], 'lost_reason' => $data['stage'] === 'lost' ? $data['lost_reason'] : null,
            'admitted_enrollment' => $data['stage'] === 'admitted' ? ($data['admitted_enrollment'] ?? null) : null,
            'owner_staff_id' => $data['owner_staff_id'] ?? null, 'course_interest' => $data['course_interest'] ?? null, 'city' => $data['city'] ?? null, 'email' => $data['email'] ?? null,
            'next_followup_at' => !empty($data['followup_local']) && !in_array($data['stage'], ['admitted', 'lost'], true) ? Carbon::parse($data['followup_local'], self::TZ)->utc() : null,
            'updated_at' => now(),
        ];
        if ($lead->stage !== $data['stage']) {
            $row['stage_changed_at'] = now('UTC');
            LeadService::log($id, 'stage', (LeadService::STAGES[$lead->stage] ?? $lead->stage) . ' → ' . LeadService::STAGES[$data['stage']] . ($data['stage'] === 'lost' ? ' (' . $data['lost_reason'] . ')' : ''), $actor);
        }
        if ($row['next_followup_at'] && (string) $lead->next_followup_at !== $row['next_followup_at']->format('Y-m-d H:i:s')) {
            LeadService::log($id, 'system', 'Next follow-up: ' . $row['next_followup_at']->copy()->tz(self::TZ)->format('d M Y, h:i A'), $actor);
        }
        if ((int) $lead->owner_staff_id !== (int) $row['owner_staff_id']) {
            LeadService::log($id, 'system', 'Assigned to ' . ($row['owner_staff_id'] ? ExamActor::label('staff', $row['owner_staff_id']) : 'nobody'), $actor);
        }
        DB::table('erp_leads')->where('id', $id)->update($row);

        return back()->with('success', 'Lead updated.');
    }

    public function activity(Request $request, int $id)
    {
        $this->find($id);
        $data = $request->validate(['type' => 'required|in:note,call,whatsapp,email,visit', 'body' => 'required|string|max:2000']);
        LeadService::log($id, $data['type'], $data['body'], self::actor());
        $lead = $this->find($id);
        if ($lead->stage === 'new' && in_array($data['type'], ['call', 'whatsapp', 'email', 'visit'], true)) {
            DB::table('erp_leads')->where('id', $id)->update(['stage' => 'contacted', 'stage_changed_at' => now('UTC'), 'updated_at' => now()]);
            LeadService::log($id, 'stage', 'New → Contacted', self::actor());
        } else {
            DB::table('erp_leads')->where('id', $id)->update(['updated_at' => now()]);
        }

        return back()->with('success', 'Added to the timeline.');
    }

    public function import()
    {
        $n = LeadService::importContactMessages();

        return back()->with('success', "$n website message(s) added as leads.");
    }

    private function find(int $id): object
    {
        $l = DB::table('erp_leads')->where('id', $id)->whereNull('institute_id')->first();
        abort_unless($l, 404);

        return $l;
    }
}
