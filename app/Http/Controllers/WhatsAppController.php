<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\ExamActor;
use App\Support\LeadService;
use App\Support\WhatsApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Free WhatsApp messages: templates (admin), one-click send for a lead or a student, and a class-wise send list. */
class WhatsAppController extends Controller
{
    /** Opens WhatsApp with the filled message (in a new tab) and logs it. */
    public function send(Request $request)
    {
        $data = $request->validate(['kind' => 'required|in:lead,student', 'template' => 'required|integer', 'lead' => 'required_if:kind,lead|nullable|integer',
            'source' => 'required_if:kind,student|nullable|string|max:20', 'enrollment' => 'required_if:kind,student|nullable|string|max:100']);
        $tpl = DB::table('wa_templates')->where('id', $data['template'])->where('audience', $data['kind'])->where('active', true)->first();
        abort_unless($tpl, 404);

        if ($data['kind'] === 'lead') {
            $actor = ErpCrmController::actor();
            abort_unless($actor, 403);
            $lead = DB::table('erp_leads')->where('id', $data['lead'])->whereNull('institute_id')->first();
            abort_unless($lead, 404);
            $vars = WhatsApp::leadVars($lead);
            $key = (string) $lead->id;
        } else {
            $actor = PanelSearchController::actor();
            if (!$actor && ($fee = ErpFeeController::actor())) {
                $actor = $fee + ['centre' => null];   // Accounts staff, from the fee dues report
            }
            abort_unless($actor, 403);
            $vars = WhatsApp::studentVars($data['source'], $data['enrollment']);
            abort_unless($vars, 404);
            abort_if($actor['centre'] !== null && $vars['_centre'] !== $actor['centre'], 403);
            $key = $data['source'] . '|' . $data['enrollment'];
        }
        if (!$vars['_number']) {
            return response()->view('whatsapp.no-number', ['name' => $vars['name']], 422);
        }
        WhatsApp::log($tpl->id, $data['kind'], $key, $vars['_number'], $actor);
        if ($data['kind'] === 'lead') {
            LeadService::log($lead->id, 'whatsapp', 'WhatsApp opened: ' . $tpl->title, $actor);
            if ($lead->stage === 'new') {
                DB::table('erp_leads')->where('id', $lead->id)->update(['stage' => 'contacted', 'stage_changed_at' => now('UTC'), 'updated_at' => now()]);
                LeadService::log($lead->id, 'stage', 'New → Contacted', $actor);
            }
        }

        return redirect()->away(WhatsApp::link($vars['_number'], WhatsApp::fill($tpl->body, $vars)));
    }

    /** One class (course + session), one message: a list to go through, with who was already sent it. */
    public function bulk(Request $request, ExamModeService $exam)
    {
        $actor = PanelSearchController::actor();
        abort_unless($actor, 403);
        $f = $request->validate(['template' => 'nullable|integer', 'course' => 'nullable|string|max:250', 'session' => 'nullable|string|max:100', 'centre' => 'nullable|string|max:250']);
        $templates = WhatsApp::templates('student');
        $tpl = $templates->firstWhere('id', (int) ($f['template'] ?? 0));
        $centre = $actor['centre'] ?? (($f['centre'] ?? '') ?: null);
        $students = collect();
        $sent = collect();
        $preview = null;
        if ($tpl && !empty($f['course'])) {
            $students = collect($exam->studentsForCourse($f['course'], ($f['session'] ?? '') ?: null, null, $centre))->take(1000);
            $numbers = WhatsApp::numbersFor($students->all());
            $students = $students->map(fn ($s) => $s + ['number' => $numbers[$s['source'] . '|' . $s['enrollment_no']] ?? null]);
            $sent = DB::table('wa_sends')->where('wa_template_id', $tpl->id)->where('to_type', 'student')->where('created_at', '>=', now('UTC')->subDays(7))
                ->whereIn('to_key', $students->map(fn ($s) => $s['source'] . '|' . $s['enrollment_no'])->all())
                ->selectRaw('to_key, MAX(created_at) AS at')->groupBy('to_key')->pluck('at', 'to_key');
            if ($first = $students->first()) {
                $preview = WhatsApp::fill($tpl->body, WhatsApp::studentVars($first['source'], $first['enrollment_no']) ?? []);
            }
        }
        $courses = DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')->unique()->values();
        $centres = $actor['centre'] === null ? \App\Models\AddInstitute::orderBy('institute_name')->pluck('institute_name')->filter()->unique()->values() : collect();

        return view('whatsapp.bulk', compact('actor', 'f', 'templates', 'tpl', 'students', 'sent', 'preview', 'courses', 'centres'));
    }

    public function templates()
    {
        $this->admin();

        return view('whatsapp.templates', ['templates' => DB::table('wa_templates')->orderBy('audience')->orderBy('sort')->orderBy('id')->get(),
            'counts' => DB::table('wa_sends')->where('created_at', '>=', now('UTC')->subDays(30))->selectRaw('wa_template_id, COUNT(*) n')->groupBy('wa_template_id')->pluck('n', 'wa_template_id')]);
    }

    public function templateSave(Request $request, ?int $id = null)
    {
        $this->admin();
        $data = $request->validate(['title' => 'required|string|max:120', 'audience' => ['required', Rule::in(array_keys(WhatsApp::AUDIENCES))],
            'body' => 'required|string|max:1500', 'sort' => 'nullable|integer|min:0|max:999', 'active' => 'nullable|boolean']);
        $row = ['title' => $data['title'], 'audience' => $data['audience'], 'body' => $data['body'], 'sort' => $data['sort'] ?? 0, 'updated_at' => now()];
        if ($id) {
            abort_unless(DB::table('wa_templates')->where('id', $id)->exists(), 404);
            DB::table('wa_templates')->where('id', $id)->update($row + ['active' => (bool) ($data['active'] ?? false)]);
        } else {
            $id = DB::table('wa_templates')->insertGetId($row + ['active' => true, 'created_at' => now()]);
        }
        ExamActor::audit('whatsapp.template_saved', 'wa_template:' . $id, []);

        return back()->with('success', 'Message saved.');
    }

    public function templateDelete(int $id)
    {
        $this->admin();
        DB::table('wa_templates')->where('id', $id)->delete();
        ExamActor::audit('whatsapp.template_deleted', 'wa_template:' . $id, []);

        return back()->with('success', 'Message deleted.');
    }

    private function admin(): void
    {
        abort_unless(Auth::guard('admin')->check(), 403);
    }
}
