<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\ExamActor;
use App\Support\ExamMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Exam builder: an online exam for one course, its question-pool rules, who
 * is allotted (online-exam students only) and publishing. Times are entered
 * in India time and stored in UTC.
 */
class ExamBuilderController extends Controller
{
    private const TZ = 'Asia/Kolkata';

    public function __construct(private ExamModeService $modes)
    {
    }

    public function index()
    {
        ExamMailer::tick();
        $actor = ExamActor::current();
        $exams = DB::table('exam_exams')->orderByRaw("FIELD(status,'draft','published','cancelled','archived')")->orderByDesc('start_at')->get();
        $alloc = DB::table('exam_allocations')->where('status', 'active')->select('exam_id', DB::raw('COUNT(*) n'))->groupBy('exam_id')->pluck('n', 'exam_id');

        return view('exam.exams.index', compact('actor', 'exams', 'alloc') + ['tz' => self::TZ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        $exam = $this->find($id);
        abort_unless($exam->status === 'draft', 409, 'Only draft exams can be changed. Cancel a published exam to change it.');

        return $this->form($exam);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $actor = ExamActor::current();
        $id = DB::table('exam_exams')->insertGetId($this->row($data) + [
            'code' => $this->code($data['course_name']), 'status' => 'draft',
            'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
        ]);
        ExamActor::audit('exam.created', 'exam:' . $id);

        return redirect()->route('exam-exams-show', $id)->with('success', 'Exam saved as a draft. Now add question rules and allot students.');
    }

    public function update(Request $request, int $id)
    {
        $exam = $this->find($id);
        abort_unless($exam->status === 'draft', 409);
        $data = $this->validated($request);
        DB::table('exam_exams')->where('id', $id)->update($this->row($data) + ['updated_at' => now()]);
        ExamActor::audit('exam.updated', 'exam:' . $id);

        return redirect()->route('exam-exams-show', $id)->with('success', 'Exam details saved.');
    }

    public function show(Request $request, int $id)
    {
        $exam = $this->find($id);
        $rules = DB::table('exam_pool_rules')->where('exam_id', $id)->get()->map(function ($r) use ($exam) {
            $r->available = $this->poolQuery($exam, $r)->count();
            return $r;
        });
        $allocations = DB::table('exam_allocations')->where('exam_id', $id)->where('status', 'active')->get();
        $eligible = $this->eligible($exam, $allocations);
        $candidates = collect($this->modes->onlineStudents($exam->course_name));

        return view('exam.exams.show', [
            'actor' => ExamActor::current(),
            'exam' => $exam,
            'rules' => $rules,
            'allocations' => $allocations,
            'eligible' => $eligible,
            'offlineCount' => $this->modes->offlineCount($exam->course_name),
            'candidates' => $candidates,
            'sessions' => $candidates->pluck('session')->filter()->unique()->sort()->values(),
            'batches' => $candidates->pluck('batch_month')->filter()->unique()->values(),
            'institutes' => $candidates->pluck('institute')->filter()->unique()->sort()->values(),
            'subjects' => DB::table('exam_questions')->where('is_current', true)->where('status', 'approved')->where(fn ($w) => $w->whereNull('course_name')->orWhere('course_name', $exam->course_name))->whereNotNull('subject')->distinct()->orderBy('subject')->pluck('subject'),
            'topics' => DB::table('exam_questions')->where('is_current', true)->where('status', 'approved')->where(fn ($w) => $w->whereNull('course_name')->orWhere('course_name', $exam->course_name))->whereNotNull('topic')->distinct()->orderBy('topic')->pluck('topic'),
            'checks' => $this->publishChecks($exam, $rules, $eligible),
            'tz' => self::TZ,
            'examiners' => DB::table('exam_examiners as x')->join('staff_members as s', 's.id', '=', 'x.staff_id')->where('x.exam_id', $id)->get(['x.id', 's.name', 's.email', 's.role']),
            'examinerChoices' => DB::table('staff_members')->where('is_active', true)->whereIn('role', ['examiner', 'exam_controller'])->orderBy('name')->get(['id', 'name', 'role']),
            'results' => $this->results($exam),
            'releaseBlockers' => $this->releaseBlockers($exam),
            'mailStats' => ExamMailer::stats($id),
            'mailRecent' => DB::table('exam_mail_outbox')->where('exam_id', $id)->whereIn('status', ['failed', 'no_email'])->orderByDesc('id')->limit(15)->get(['kind', 'to_name', 'enrollment_no', 'status', 'last_error']),
        ]);
    }

    public function assignExaminer(Request $request, int $id)
    {
        $this->find($id);
        $data = $request->validate(['staff_id' => 'required|integer']);
        $ok = DB::table('staff_members')->where('id', $data['staff_id'])->where('is_active', true)->whereIn('role', ['examiner', 'exam_controller'])->exists();
        if (!$ok) {
            return back()->with('failed', 'Choose an active Examiner or Exam Controller.');
        }
        DB::table('exam_examiners')->updateOrInsert(['exam_id' => $id, 'staff_id' => $data['staff_id']], ['created_at' => now(), 'updated_at' => now()]);
        ExamActor::audit('exam.examiner_assigned', 'exam:' . $id, $data);
        ExamMailer::examiner($this->find($id), (int) $data['staff_id']);

        return back()->with('success', 'Examiner assigned. They get an email about it.');
    }

    public function removeExaminer(int $id, int $rowId)
    {
        DB::table('exam_examiners')->where('exam_id', $id)->where('id', $rowId)->delete();
        ExamActor::audit('exam.examiner_removed', 'exam:' . $id, ['row' => $rowId]);

        return back()->with('success', 'Examiner removed from this exam.');
    }

    public function release(int $id)
    {
        $exam = $this->find($id);
        $blockers = $this->releaseBlockers($exam);
        if ($blockers) {
            return back()->with('failed', 'Results cannot be released yet: ' . implode('; ', $blockers) . '.');
        }
        DB::table('exam_exams')->where('id', $id)->update(['result_released_at' => now('UTC'), 'updated_at' => now()]);
        ExamActor::audit('exam.results_released', 'exam:' . $id, ['students' => count($this->results($exam))]);
        $mails = ExamMailer::results($exam);

        return back()->with('success', "Results released. Students now see their marks in the Online Exam Portal; $mails result email(s) are being sent.");
    }

    public function exportCsv(int $id)
    {
        $exam = $this->find($id);
        $rows = $this->results($exam);
        $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;   // spreadsheet formula injection
        ExamActor::audit('exam.results_exported', 'exam:' . $id, ['rows' => count($rows)]);

        return response()->streamDownload(function () use ($rows, $exam, $safe) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Exam', 'Script', 'Enrollment no', 'Name', 'Status', 'MCQ score', 'Written score', 'Final score', 'Result', 'Submitted (IST)']);
            foreach ($rows as $r) {
                fputcsv($out, array_map($safe, [$exam->code, 'S-' . $r->id, $r->enrollment_no, $r->student_name, $r->status, $r->mcq_score, $r->written_score, $r->final_score, $r->result,
                    $r->submitted_at ? Carbon::parse($r->submitted_at, 'UTC')->tz(self::TZ)->format('Y-m-d H:i') : '']));
            }
            fclose($out);
        }, 'results-' . $exam->code . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Every attempt of the exam with its scores (in-progress attempts past their deadline are closed first). */
    private function results(object $exam)
    {
        $svc = app(\App\Services\OnlineExamService::class);
        DB::table('exam_attempts')->where('exam_id', $exam->id)->where('status', 'in_progress')->get()->each(fn ($a) => $svc->expireIfDue($a));
        $written = DB::table('exam_answer_evaluations as v')->join('exam_attempts as a', 'a.id', '=', 'v.attempt_id')
            ->where('a.exam_id', $exam->id)->where('v.status', 'approved')->select('v.attempt_id', DB::raw('SUM(v.marks) s'))->groupBy('v.attempt_id')->pluck('s', 'attempt_id');

        return DB::table('exam_attempts')->where('exam_id', $exam->id)->orderBy('enrollment_no')->get()->map(function ($a) use ($written, $exam) {
            $a->written_score = isset($written[$a->id]) ? (float) $written[$a->id] : null;
            $a->result = $a->final_score === null ? ($a->status === 'in_progress' ? 'In progress' : 'Pending evaluation') : ((float) $a->final_score >= (float) $exam->pass_marks ? 'PASS' : 'NOT PASSED');
            return $a;
        });
    }

    private function releaseBlockers(object $exam): array
    {
        $b = [];
        if ($exam->status !== 'published') {
            $b[] = 'the exam is not published';
        }
        if (Carbon::parse($exam->end_at, 'UTC')->isFuture()) {
            $b[] = 'the exam window has not closed';
        }
        if ($exam->result_released_at) {
            $b[] = 'results are already released';
        }
        $pending = DB::table('exam_attempts')->where('exam_id', $exam->id)->where(fn ($w) => $w->where('status', 'in_progress')->orWhere('desc_pending', '>', 0))->count();
        if ($pending) {
            $b[] = "$pending script(s) still in progress or awaiting written-answer marks";
        }
        if (!DB::table('exam_attempts')->where('exam_id', $exam->id)->exists()) {
            $b[] = 'nobody has taken the exam';
        }

        return $b;
    }

    public function addRule(Request $request, int $id)
    {
        $exam = $this->find($id);
        abort_unless($exam->status === 'draft', 409);
        $data = $request->validate([
            'type' => ['nullable', Rule::in(array_keys(ExamQuestionController::TYPES))],
            'subject' => 'nullable|string|max:120',
            'topic' => 'nullable|string|max:120',
            'difficulty' => ['nullable', Rule::in(array_keys(ExamQuestionController::DIFFICULTY))],
            'pick_count' => 'required|integer|min:1|max:200',
        ]);
        DB::table('exam_pool_rules')->insert(['exam_id' => $id] + array_map(fn ($v) => $v === '' ? null : $v, $data));
        ExamActor::audit('exam.rule_added', 'exam:' . $id, $data);

        return back()->with('success', 'Question rule added.');
    }

    public function removeRule(int $id, int $ruleId)
    {
        abort_unless($this->find($id)->status === 'draft', 409);
        DB::table('exam_pool_rules')->where('exam_id', $id)->where('id', $ruleId)->delete();
        ExamActor::audit('exam.rule_removed', 'exam:' . $id, ['rule' => $ruleId]);

        return back()->with('success', 'Rule removed.');
    }

    public function addAllocation(Request $request, int $id)
    {
        $exam = $this->find($id);
        abort_unless(in_array($exam->status, ['draft', 'published'], true), 409);
        $data = $request->validate([
            'session' => 'nullable|string|max:255',
            'batch_month' => 'nullable|string|max:30',
            'institute_name' => 'nullable|string|max:255',
            'student' => 'nullable|string|max:140',     // "source|enrollment"
        ]);
        $row = ['session' => $data['session'] ?: null, 'batch_month' => $data['batch_month'] ?: null, 'institute_name' => $data['institute_name'] ?: null, 'student_source' => null, 'enrollment_no' => null];
        if (!empty($data['student'])) {
            [$src, $enr] = array_pad(explode('|', $data['student'], 2), 2, null);
            // Only an online-exam student of this course can be allotted by name.
            $ok = collect($this->modes->onlineStudents($exam->course_name))->contains(fn ($s) => $s['source'] === $src && $s['enrollment_no'] === $enr);
            if (!$ok) {
                return back()->with('failed', 'That student does not take the online exam for this course, so they cannot be allotted.');
            }
            $row['student_source'] = $src;
            $row['enrollment_no'] = $enr;
        }
        $actor = ExamActor::current();
        DB::table('exam_allocations')->insert($row + ['exam_id' => $id, 'status' => 'active', 'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now()]);
        ExamActor::audit('exam.allotted', 'exam:' . $id, $row);

        $count = count($this->eligible($exam, collect([(object) $row])));
        $note = '';
        if ($exam->status === 'published') {
            $note = ' ' . ExamMailer::published($exam) . ' new student(s) are being emailed the schedule.';
        }

        return back()->with('success', "Allotment added: $count student(s) match it." . $note);
    }

    public function cancelAllocation(int $id, int $allocationId)
    {
        DB::table('exam_allocations')->where('exam_id', $id)->where('id', $allocationId)->update(['status' => 'cancelled', 'updated_at' => now()]);
        ExamActor::audit('exam.allotment_cancelled', 'exam:' . $id, ['allocation' => $allocationId]);

        return back()->with('success', 'Allotment removed.');
    }

    public function publish(int $id)
    {
        $exam = $this->find($id);
        abort_unless($exam->status === 'draft', 409);
        $rules = DB::table('exam_pool_rules')->where('exam_id', $id)->get()->map(function ($r) use ($exam) {
            $r->available = $this->poolQuery($exam, $r)->count();
            return $r;
        });
        $eligible = $this->eligible($exam, DB::table('exam_allocations')->where('exam_id', $id)->where('status', 'active')->get());
        $failed = collect($this->publishChecks($exam, $rules, $eligible))->where('ok', false);
        if ($failed->isNotEmpty()) {
            return back()->with('failed', 'Cannot publish yet: ' . $failed->pluck('label')->implode('; ') . '.');
        }
        $actor = ExamActor::current();
        DB::table('exam_exams')->where('id', $id)->update(['status' => 'published', 'published_by_type' => $actor['type'], 'published_by' => $actor['id'], 'published_at' => now('UTC'), 'updated_at' => now()]);
        ExamActor::audit('exam.published', 'exam:' . $id, ['students' => count($eligible)]);
        $mails = ExamMailer::published($this->find($id));

        return back()->with('success', 'Exam published for ' . count($eligible) . " student(s); $mails schedule email(s) are being sent.");
    }

    public function cancel(Request $request, int $id)
    {
        $exam = $this->find($id);
        abort_unless(in_array($exam->status, ['draft', 'published'], true), 409);
        $data = $request->validate(['reason' => 'required|string|min:5|max:500']);
        DB::table('exam_exams')->where('id', $id)->update(['status' => 'cancelled', 'updated_at' => now()]);
        ExamActor::audit('exam.cancelled', 'exam:' . $id, $data);
        if ($exam->status === 'published') {
            ExamMailer::cancelled($exam, $data['reason']);
        }

        return redirect()->route('exam-exams')->with('success', 'Exam cancelled.');
    }

    /** Put failed exam emails back in the queue. */
    public function mailRetry(int $id)
    {
        $this->find($id);
        $n = ExamMailer::retry($id);
        ExamActor::audit('exam.mail_retry', 'exam:' . $id, ['emails' => $n]);

        return back()->with('success', "$n email(s) queued again.");
    }

    /** Send waiting exam emails now (instead of a few at a time in the background). */
    public function mailSend(int $id)
    {
        $this->find($id);
        [$sent, $failed] = ExamMailer::drain(40, 40);

        return back()->with($failed ? 'failed' : 'success', "$sent email(s) sent" . ($failed ? ", $failed could not be sent (they will be tried again)." : '.'));
    }

    // ---------------------------------------------------------------------

    /** Students matched by any active allotment (every filled field must match). */
    public function eligible(object $exam, $allocations): array
    {
        $students = $this->modes->onlineStudents($exam->course_name);
        $out = [];
        foreach ($allocations as $al) {
            foreach ($students as $s) {
                if ($al->student_source && ($al->student_source !== $s['source'] || $al->enrollment_no !== $s['enrollment_no'])) {
                    continue;
                }
                if ($al->session && $al->session !== $s['session']) continue;
                if ($al->batch_month && $al->batch_month !== $s['batch_month']) continue;
                if ($al->institute_name && $al->institute_name !== $s['institute']) continue;
                $out[$s['source'] . '|' . $s['enrollment_no']] = $s;
            }
        }

        return array_values($out);
    }

    private function publishChecks(object $exam, $rules, array $eligible): array
    {
        $start = Carbon::parse($exam->start_at, 'UTC');
        $totalPick = $rules->sum('pick_count');

        return [
            ['label' => 'At least one question rule', 'ok' => $rules->isNotEmpty()],
            ['label' => 'Enough approved questions for every rule', 'ok' => $rules->isNotEmpty() && $rules->every(fn ($r) => $r->available >= $r->pick_count)],
            ['label' => 'At least one student allotted', 'ok' => count($eligible) > 0],
            ['label' => 'Start time is in the future', 'ok' => $start->isFuture()],
            ['label' => 'Duration fits inside the exam window', 'ok' => Carbon::parse($exam->end_at, 'UTC')->diffInMinutes($start, true) >= $exam->duration_min],
            ['label' => "Paper size: $totalPick question(s)", 'ok' => $totalPick > 0],
        ];
    }

    private function poolQuery(object $exam, object $rule)
    {
        return DB::table('exam_questions')->where('is_current', true)->where('status', 'approved')
            ->where(fn ($w) => $w->whereNull('course_name')->orWhere('course_name', $exam->course_name))
            ->when($rule->type, fn ($q) => $q->where('type', $rule->type))
            ->when($rule->subject, fn ($q) => $q->where('subject', $rule->subject))
            ->when($rule->topic, fn ($q) => $q->where('topic', $rule->topic))
            ->when($rule->difficulty, fn ($q) => $q->where('difficulty', $rule->difficulty));
    }

    private function form(?object $exam)
    {
        return view('exam.exams.form', [
            'actor' => ExamActor::current(),
            'exam' => $exam,
            'courses' => DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')->unique()->values(),
            'sessions' => DB::table('academic_sessions')->orderByDesc('session_name')->pluck('session_name'),
            'tz' => self::TZ,
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'course_name' => 'required|string|max:255|exists:create_courses,academic_course_name',
            'session' => 'nullable|string|max:255',
            'instructions' => 'nullable|string|max:5000',
            'start_local' => 'required|date',
            'end_local' => 'required|date|after:start_local',
            'duration_min' => 'required|integer|min:5|max:600',
            'late_entry_min' => 'required|integer|min:0|max:120',
            'pass_marks' => 'required|numeric|min:0|max:1000',
            'negative_marking' => 'required|numeric|min:0|max:1',
            'max_overlap_pct' => 'required|integer|min:0|max:100',
            'shuffle_options' => 'nullable|boolean',
            'require_webcam' => 'nullable|boolean',
        ], ['end_local.after' => 'The exam window must end after it starts.']);
    }

    private function row(array $d): array
    {
        return [
            'title' => $d['title'], 'course_name' => $d['course_name'], 'session' => $d['session'] ?: null,
            'instructions' => $d['instructions'] ?: null, 'duration_min' => $d['duration_min'],
            'start_at' => Carbon::parse($d['start_local'], self::TZ)->utc(), 'end_at' => Carbon::parse($d['end_local'], self::TZ)->utc(),
            'late_entry_min' => $d['late_entry_min'], 'pass_marks' => $d['pass_marks'], 'negative_marking' => $d['negative_marking'],
            'max_overlap_pct' => $d['max_overlap_pct'], 'shuffle_options' => (bool) ($d['shuffle_options'] ?? false), 'require_webcam' => (bool) ($d['require_webcam'] ?? false),
        ];
    }

    private function code(string $course): string
    {
        $prefix = strtoupper(Str::limit(preg_replace('/[^A-Za-z]/', '', Str::of($course)->explode(' ')->map(fn ($w) => substr($w, 0, 1))->implode('')), 6, ''));
        do {
            $code = ('' . org_short('GAHSC') . '-OE-') . ($prefix ?: 'EX') . '-' . now()->format('ym') . '-' . random_int(1000, 9999);
        } while (DB::table('exam_exams')->where('code', $code)->exists());

        return $code;
    }

    private function find(int $id): object
    {
        $exam = DB::table('exam_exams')->where('id', $id)->first();
        abort_unless($exam, 404);

        return $exam;
    }
}
