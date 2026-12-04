<?php

namespace App\Http\Controllers;

use App\Services\OnlineExamService;
use App\Support\ExamActor;
use App\Support\ExamMailer;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Online exam re-evaluation (free).
 *  1. Student: within WINDOW_DAYS of the result, asks for chosen written answers to be checked again.
 *  2. Manager (admin or Exam Controller): accepts and assigns a second examiner (never the first one), or rejects with a reason.
 *  3. Second examiner: marks those answers again WITHOUT seeing the first marks or the student's name.
 *  4. A manager other than the second examiner approves: the re-checked marks replace the old ones
 *     (they may go up or down), the total is recalculated, history and audit keep both, the student is emailed.
 *     Or returns it to the second examiner with a note.
 * MCQ answers are scored by the server and are not re-evaluated.
 */
class ExamReevalController extends Controller
{
    public const WINDOW_DAYS = 15;
    public const STATUSES = ['requested' => 'Requested', 'assigned' => 'With second examiner', 'submitted' => 'Waiting for approval', 'done' => 'Completed', 'rejected' => 'Not accepted'];

    public function __construct(private OnlineExamService $svc)
    {
    }

    // ================================================================ student

    public function form(int $attemptId)
    {
        [$student, $a] = $this->studentAttempt($attemptId);
        if ($why = $this->notEligible($a)) {
            return redirect()->route('online-exam-results')->with('failed', $why);
        }

        return view('studentsupport.online-exam.reeval', ['a' => $a, 'items' => $this->writtenItems($a->id), 'days' => self::WINDOW_DAYS]);
    }

    public function request(Request $request, int $attemptId)
    {
        [$student, $a] = $this->studentAttempt($attemptId);
        if ($why = $this->notEligible($a)) {
            return redirect()->route('online-exam-results')->with('failed', $why);
        }
        $items = $this->writtenItems($a->id)->keyBy('question_id');
        $data = $request->validate([
            'questions' => 'required|array|min:1', 'questions.*' => 'integer',
            'reason' => 'required|string|min:15|max:2000', 'agree' => 'accepted',
        ], ['questions.required' => 'Tick at least one answer to be checked again.', 'reason.min' => 'Explain a little more why (at least 15 letters).',
            'agree.accepted' => 'Please confirm that you understand the marks can go up or down.']);
        $chosen = collect($data['questions'])->map(fn ($q) => (int) $q)->unique()->filter(fn ($q) => $items->has($q));
        abort_if($chosen->isEmpty(), 422, 'Choose written answers from this exam.');

        DB::transaction(function () use ($a, $student, $data, $chosen, $items) {
            $id = DB::table('exam_reevaluations')->insertGetId([
                'attempt_id' => $a->id, 'exam_id' => $a->exam_id, 'student_source' => $student['source'], 'enrollment_no' => $student['enrollment_no'],
                'student_name' => $student['name'] ?: null, 'reason' => trim($data['reason']), 'status' => 'requested', 'old_score' => $a->final_score,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('exam_reevaluation_marks')->insert($chosen->map(fn ($q) => ['reevaluation_id' => $id, 'question_id' => $q, 'old_marks' => $items[$q]->marks])->values()->all());
        });
        ExamActor::audit('reeval.requested', 'attempt:' . $a->id, ['questions' => $chosen->count()]);
        $title = 'Re-evaluation request: ' . $a->title;
        Notify::roles(['exam_controller'], $title, 'Script ' . $a->id . ' · ' . $chosen->count() . ' answer(s)', route('exam-reeval'), 'arrow-repeat');
        Notify::admin($title, 'Script ' . $a->id . ' · ' . $chosen->count() . ' answer(s)', route('exam-reeval'), 'arrow-repeat');

        return redirect()->route('online-exam-results')->with('success', 'Your re-evaluation request was sent. A different examiner will check the chosen answers; you will get an email with the outcome.');
    }

    // ================================================================ office

    public function index(Request $request)
    {
        $actor = ExamActor::evaluator();
        $status = array_key_exists((string) $request->query('status'), self::STATUSES) || $request->query('status') === 'all' ? $request->query('status') : null;
        $base = DB::table('exam_reevaluations as r')->join('exam_exams as e', 'e.id', '=', 'r.exam_id')
            ->when(!$actor['manager'], fn ($q) => $q->where('r.examiner_type', $actor['type'])->where('r.examiner_id', $actor['id']));
        $counts = (clone $base)->select('r.status', DB::raw('COUNT(*) n'))->groupBy('r.status')->pluck('n', 'status');
        $status ??= $actor['manager'] ? ($counts['requested'] ?? 0 ? 'requested' : (($counts['submitted'] ?? 0) ? 'submitted' : 'all')) : 'assigned';
        $list = (clone $base)->when($status !== 'all', fn ($q) => $q->where('r.status', $status))
            ->orderBy('r.created_at', in_array($status, ['done', 'rejected', 'all'], true) ? 'desc' : 'asc')
            ->paginate(30, ['r.*', 'e.title', 'e.code'])->withQueryString();
        $answers = DB::table('exam_reevaluation_marks')->whereIn('reevaluation_id', collect($list->items())->pluck('id'))->select('reevaluation_id', DB::raw('COUNT(*) n'))->groupBy('reevaluation_id')->pluck('n', 'reevaluation_id');

        return view('exam.reeval.index', compact('actor', 'list', 'counts', 'status', 'answers') + ['statuses' => self::STATUSES]);
    }

    public function show(int $id)
    {
        $actor = ExamActor::evaluator();
        $r = $this->find($id, $actor);
        $exam = DB::table('exam_exams')->where('id', $r->exam_id)->first();
        $marks = DB::table('exam_reevaluation_marks as m')
            ->join('exam_attempt_questions as q', fn ($j) => $j->on('q.question_id', '=', 'm.question_id')->where('q.attempt_id', '=', $r->attempt_id))
            ->leftJoin('exam_attempt_answers as ans', fn ($j) => $j->on('ans.question_id', '=', 'm.question_id')->where('ans.attempt_id', '=', $r->attempt_id))
            ->leftJoin('exam_answer_evaluations as v', fn ($j) => $j->on('v.question_id', '=', 'm.question_id')->where('v.attempt_id', '=', $r->attempt_id))
            ->leftJoin('exam_questions as bank', 'bank.id', '=', 'm.question_id')
            ->where('m.reevaluation_id', $id)->orderBy('q.position')
            ->get(['m.*', 'q.position', 'q.body', 'q.marks as max_marks', 'ans.answer', 'bank.explanation', 'v.feedback as first_feedback', 'v.examiner_type as first_type', 'v.examiner_id as first_id']);
        $isExaminer = ExamActor::same($actor, $r->examiner_type, $r->examiner_id);
        $firstExaminers = $marks->map(fn ($m) => $m->first_type . ':' . $m->first_id)->unique()->values()->all();
        $staff = $actor['manager'] && $r->status === 'requested'
            ? DB::table('staff_members')->where('is_active', 1)->whereIn('role', ['examiner', 'exam_controller'])->orderBy('name')->get(['id', 'name', 'role'])
                ->reject(fn ($s) => in_array('staff:' . $s->id, $firstExaminers, true))->values()
            : collect();
        $examinerName = $r->examiner_type ? ExamActor::label($r->examiner_type, $r->examiner_id) : null;

        return view('exam.reeval.show', compact('actor', 'r', 'exam', 'marks', 'isExaminer', 'staff', 'examinerName', 'firstExaminers') + ['statuses' => self::STATUSES]);
    }

    /** Manager: accept + assign a second examiner, or reject. */
    public function decide(Request $request, int $id)
    {
        $actor = ExamActor::evaluator();
        abort_unless($actor['manager'], 403, 'Only the admin or an Exam Controller decides re-evaluation requests.');
        $r = $this->find($id, $actor);
        abort_unless($r->status === 'requested', 409, 'This request has already been decided.');
        $data = $request->validate(['decision' => 'required|in:assign,reject', 'examiner' => 'required_if:decision,assign|nullable|string|max:20', 'note' => 'required_if:decision,reject|nullable|string|max:1000'],
            ['examiner.required_if' => 'Choose the second examiner.', 'note.required_if' => 'Write why the request is not accepted (the student sees it).']);
        $first = DB::table('exam_answer_evaluations')->where('attempt_id', $r->attempt_id)
            ->whereIn('question_id', DB::table('exam_reevaluation_marks')->where('reevaluation_id', $id)->pluck('question_id'))
            ->get(['examiner_type', 'examiner_id'])->map(fn ($v) => $v->examiner_type . ':' . $v->examiner_id)->all();

        if ($data['decision'] === 'reject') {
            DB::table('exam_reevaluations')->where('id', $id)->update(['status' => 'rejected', 'decision_note' => trim($data['note']), 'decided_by_type' => $actor['type'],
                'decided_by' => $actor['id'], 'decided_at' => now('UTC'), 'updated_at' => now()]);
            ExamActor::audit('reeval.rejected', 'reeval:' . $id);
            $this->tellStudent($r, 'reeval_rejected', ['note' => trim($data['note'])]);

            return redirect()->route('exam-reeval-show', $id)->with('success', 'Request not accepted; the student was told why.');
        }
        if ($data['examiner'] === 'me') {
            [$type, $eid] = [$actor['type'], $actor['id']];
        } else {
            abort_unless(ctype_digit((string) $data['examiner']), 422);
            $s = DB::table('staff_members')->where('id', (int) $data['examiner'])->where('is_active', 1)->whereIn('role', ['examiner', 'exam_controller'])->first();
            abort_unless($s, 422, 'Choose an active Examiner or Exam Controller.');
            [$type, $eid] = ['staff', (int) $s->id];
        }
        if (in_array($type . ':' . $eid, $first, true)) {
            return back()->with('failed', 'The second examiner must be someone who did not mark these answers the first time.');
        }
        DB::table('exam_reevaluations')->where('id', $id)->update(['status' => 'assigned', 'examiner_type' => $type, 'examiner_id' => $eid, 'updated_at' => now()]);
        ExamActor::audit('reeval.assigned', 'reeval:' . $id, ['examiner' => $type . ':' . $eid]);
        if ($type === 'staff') {
            Notify::staff($eid, 'Re-evaluation assigned to you', 'Script ' . $r->attempt_id, route('exam-reeval-show', $id), 'arrow-repeat');
        }

        return redirect()->route('exam-reeval-show', $id)->with('success', 'Assigned to ' . ExamActor::label($type, $eid) . '.');
    }

    /** Second examiner: new marks (blind). */
    public function mark(Request $request, int $id)
    {
        $actor = ExamActor::evaluator();
        $r = $this->find($id, $actor);
        abort_unless(ExamActor::same($actor, $r->examiner_type, $r->examiner_id), 403, 'Only the assigned second examiner marks this.');
        abort_unless(in_array($r->status, ['assigned'], true), 409, 'These marks are already submitted.');
        $rows = DB::table('exam_reevaluation_marks as m')->join('exam_attempt_questions as q', fn ($j) => $j->on('q.question_id', '=', 'm.question_id')->where('q.attempt_id', '=', $r->attempt_id))
            ->where('m.reevaluation_id', $id)->get(['m.id', 'm.question_id', 'q.marks as max_marks']);
        $rules = ['action' => 'required|in:draft,submit'];
        foreach ($rows as $m) {
            $rules['marks.' . $m->question_id] = ($request->input('action') === 'submit' ? 'required' : 'nullable') . '|numeric|min:0|max:' . (float) $m->max_marks;
            $rules['feedback.' . $m->question_id] = 'nullable|string|max:2000';
        }
        $data = $request->validate($rules, ['marks.*.required' => 'Give marks for every answer before submitting.', 'marks.*.max' => 'Marks cannot be more than the question carries.']);
        DB::transaction(function () use ($rows, $data, $id, $r) {
            foreach ($rows as $m) {
                DB::table('exam_reevaluation_marks')->where('id', $m->id)->update(['new_marks' => $data['marks'][$m->question_id] ?? null, 'feedback' => ($data['feedback'][$m->question_id] ?? null) ?: null]);
            }
            DB::table('exam_reevaluations')->where('id', $id)->update(['status' => $data['action'] === 'submit' ? 'submitted' : $r->status, 'decision_note' => null, 'updated_at' => now()]);
        });
        ExamActor::audit('reeval.' . ($data['action'] === 'submit' ? 'marked' : 'draft'), 'reeval:' . $id);
        if ($data['action'] === 'submit') {
            Notify::roles(['exam_controller'], 'Re-evaluation marks to approve', 'Script ' . $r->attempt_id, route('exam-reeval-show', $id), 'arrow-repeat');
            Notify::admin('Re-evaluation marks to approve', 'Script ' . $r->attempt_id, route('exam-reeval-show', $id), 'arrow-repeat');
        }

        return redirect()->route('exam-reeval-show', $id)->with('success', $data['action'] === 'submit' ? 'Marks submitted for approval.' : 'Draft saved.');
    }

    /** Manager other than the second examiner: approve (marks replaced) or return. */
    public function review(Request $request, int $id)
    {
        $actor = ExamActor::evaluator();
        abort_unless($actor['manager'], 403, 'Only the admin or an Exam Controller approves re-evaluation.');
        $r = $this->find($id, $actor);
        abort_unless($r->status === 'submitted', 409, 'Nothing is waiting for approval.');
        if (ExamActor::same($actor, $r->examiner_type, $r->examiner_id)) {
            return back()->with('failed', 'You re-checked these answers, so someone else has to approve them.');
        }
        $data = $request->validate(['decision' => 'required|in:approve,return', 'note' => 'required_if:decision,return|nullable|string|max:1000'], ['note.required_if' => 'Say what the examiner should look at again.']);
        if ($data['decision'] === 'return') {
            DB::table('exam_reevaluations')->where('id', $id)->update(['status' => 'assigned', 'decision_note' => trim($data['note']), 'updated_at' => now()]);
            ExamActor::audit('reeval.returned', 'reeval:' . $id);
            if ($r->examiner_type === 'staff') {
                Notify::staff((int) $r->examiner_id, 'Re-evaluation returned to you', trim($data['note']), route('exam-reeval-show', $id), 'arrow-repeat');
            }

            return redirect()->route('exam-reeval-show', $id)->with('success', 'Returned to the second examiner.');
        }

        $changed = 0;
        DB::transaction(function () use ($r, $id, $actor, &$changed) {
            $rows = DB::table('exam_reevaluation_marks')->where('reevaluation_id', $id)->get();
            foreach ($rows as $m) {
                $v = DB::table('exam_answer_evaluations')->where('attempt_id', $r->attempt_id)->where('question_id', $m->question_id)->lockForUpdate()->first();
                if (!$v || $m->new_marks === null) {
                    continue;
                }
                if ((float) $v->marks !== (float) $m->new_marks) {
                    $changed++;
                }
                DB::table('exam_answer_evaluations')->where('id', $v->id)->update(['marks' => $m->new_marks, 'feedback' => $m->feedback ?: $v->feedback, 'updated_at' => now()]);
                DB::table('exam_evaluation_history')->insert(['evaluation_id' => $v->id, 'old_marks' => $v->marks, 'new_marks' => $m->new_marks, 'action' => 'reevaluated',
                    'actor_type' => $actor['type'], 'actor_id' => $actor['id'], 'note' => 'Re-evaluation #' . $id . ' (second examiner ' . ExamActor::label($r->examiner_type, $r->examiner_id) . ')', 'created_at' => now('UTC')]);
            }
            $this->svc->recomputeFinal($r->attempt_id);
            DB::table('exam_reevaluations')->where('id', $id)->update(['status' => 'done', 'new_score' => DB::table('exam_attempts')->where('id', $r->attempt_id)->value('final_score'),
                'decided_by_type' => $actor['type'], 'decided_by' => $actor['id'], 'decided_at' => now('UTC'), 'updated_at' => now()]);
        });
        $r = DB::table('exam_reevaluations')->where('id', $id)->first();
        ExamActor::audit('reeval.approved', 'reeval:' . $id, ['old' => $r->old_score, 'new' => $r->new_score, 'answers_changed' => $changed]);
        $pass = (float) DB::table('exam_exams')->where('id', $r->exam_id)->value('pass_marks');
        $this->tellStudent($r, 'reeval_done', ['old' => self::num($r->old_score), 'new' => self::num($r->new_score), 'result' => (float) $r->new_score >= $pass ? 'PASS' : 'NOT PASSED']);

        return redirect()->route('exam-reeval-show', $id)->with('success', 'Approved. Total ' . self::num($r->old_score) . ' → ' . self::num($r->new_score) . '. The student was emailed.');
    }

    public static function pendingCount(?array $actor): int
    {
        if (!$actor) {
            return 0;
        }
        $q = DB::table('exam_reevaluations');

        return $actor['manager'] ? $q->whereIn('status', ['requested', 'submitted'])->count()
            : $q->where('status', 'assigned')->where('examiner_type', $actor['type'])->where('examiner_id', $actor['id'])->count();
    }

    public static function num($v): string
    {
        return $v === null ? '—' : rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
    }

    // ================================================================ helpers

    private function studentAttempt(int $attemptId): array
    {
        $student = $this->svc->student();
        if (!$student) {
            session(['student_return' => route('online-exam-results')]);
            abort(redirect()->route('Studentlogin')->with('failed', 'Please sign in to the student portal.'));
        }
        $a = DB::table('exam_attempts as a')->join('exam_exams as e', 'e.id', '=', 'a.exam_id')
            ->where('a.id', $attemptId)->where('a.student_source', $student['source'])->where('a.enrollment_no', $student['enrollment_no'])
            ->first(['a.*', 'e.title', 'e.code', 'e.course_name', 'e.pass_marks', 'e.result_released_at']);
        abort_unless($a, 404);

        return [$student, $a];
    }

    /** Null when the student may ask, otherwise why not. */
    public static function notEligible(object $a): ?string
    {
        if (!$a->result_released_at || Carbon::parse($a->result_released_at, 'UTC')->isFuture() || $a->final_score === null) {
            return 'Re-evaluation opens after your result is released.';
        }
        if (Carbon::parse($a->result_released_at, 'UTC')->addDays(self::WINDOW_DAYS)->isPast()) {
            return 'Re-evaluation could be asked within ' . self::WINDOW_DAYS . ' days of the result; that time is over.';
        }
        if (DB::table('exam_reevaluations')->where('attempt_id', $a->id)->exists()) {
            return 'You have already asked for re-evaluation of this exam.';
        }
        if (!DB::table('exam_answer_evaluations')->where('attempt_id', $a->id)->where('status', 'approved')->exists()) {
            return 'This exam has only multiple-choice answers, which the computer marks; they are not re-evaluated.';
        }

        return null;
    }

    /** The student's written answers with the approved marks. */
    private function writtenItems(int $attemptId)
    {
        return DB::table('exam_attempt_questions as q')
            ->join('exam_answer_evaluations as v', fn ($j) => $j->on('v.question_id', '=', 'q.question_id')->on('v.attempt_id', '=', 'q.attempt_id'))
            ->where('q.attempt_id', $attemptId)->whereNotIn('q.type', OnlineExamService::OBJECTIVE)->where('v.status', 'approved')
            ->orderBy('q.position')->get(['q.question_id', 'q.position', 'q.body', 'q.marks as max_marks', 'v.marks', 'v.feedback']);
    }

    private function find(int $id, array $actor): object
    {
        $r = DB::table('exam_reevaluations')->where('id', $id)->first();
        abort_unless($r, 404);
        abort_unless($actor['manager'] || ExamActor::same($actor, $r->examiner_type, $r->examiner_id), 403, 'This re-evaluation is not assigned to you.');

        return $r;
    }

    private function tellStudent(object $r, string $kind, array $extra): void
    {
        try {
            $exam = DB::table('exam_exams')->where('id', $r->exam_id)->first(['title', 'code']);
            $c = app(\App\Services\ExamModeService::class)->contact($r->student_source, $r->enrollment_no) ?? [];
            $email = filter_var(trim((string) ($c['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: null;
            $subject = ($kind === 'reeval_done' ? 'Re-evaluation result: ' : 'Re-evaluation request not accepted: ') . ($exam->title ?? 'Online exam');
            DB::table('exam_mail_outbox')->insertOrIgnore([
                'exam_id' => $r->exam_id, 'kind' => $kind, 'recipient_type' => 'student', 'student_source' => $r->student_source, 'enrollment_no' => $r->enrollment_no,
                'to_email' => $email, 'to_name' => trim((string) ($c['name'] ?? '')) ?: $r->student_name, 'subject' => Str::limit($subject, 250, ''),
                'payload' => json_encode($extra + ['exam_title' => $exam->title ?? '', 'exam_code' => $exam->code ?? '', 'enrollment_no' => $r->enrollment_no, 'link' => route('online-exam-results')]),
                'status' => $email ? 'queued' : 'no_email', 'dedupe_key' => $kind . '|' . $r->id, 'created_at' => now(), 'updated_at' => now(),
            ]);
            if ($email) {
                ExamMailer::kick();
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
