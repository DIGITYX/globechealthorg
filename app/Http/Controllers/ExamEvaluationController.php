<?php

namespace App\Http\Controllers;

use App\Services\OnlineExamService;
use App\Support\ExamActor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Written-answer evaluation.
 *  - Examiners see only exams they are assigned to, and scripts without names.
 *  - Marks are saved as a draft, then submitted.
 *  - A manager (admin or Exam Controller) other than the examiner approves
 *    or returns each mark with a note. Every change is kept in history.
 *  - When all written answers of a script are approved, the final score is set.
 */
class ExamEvaluationController extends Controller
{
    private const OBJECTIVE = OnlineExamService::OBJECTIVE;

    public function __construct(private OnlineExamService $svc)
    {
    }

    public function index()
    {
        $actor = ExamActor::evaluator();
        $examIds = $this->visibleExamIds($actor);
        $exams = DB::table('exam_exams')->whereIn('id', $examIds)->orderByDesc('start_at')->get()->map(function ($e) {
            $attempts = DB::table('exam_attempts')->where('exam_id', $e->id)->whereIn('status', ['submitted', 'expired']);
            $e->scripts = (clone $attempts)->count();
            $e->pending_scripts = (clone $attempts)->where('desc_pending', '>', 0)->count();
            $e->awaiting_approval = DB::table('exam_answer_evaluations as v')->join('exam_attempts as a', 'a.id', '=', 'v.attempt_id')
                ->where('a.exam_id', $e->id)->where('v.status', 'submitted')->count();
            return $e;
        });

        return view('exam.evaluate.index', compact('actor', 'exams'));
    }

    public function exam(int $examId)
    {
        $actor = ExamActor::evaluator();
        $exam = $this->allowedExam($actor, $examId);
        $written = DB::table('exam_attempt_questions as q')->join('exam_attempts as a', 'a.id', '=', 'q.attempt_id')
            ->where('a.exam_id', $examId)->whereNotIn('q.type', self::OBJECTIVE)
            ->select('q.attempt_id', DB::raw('COUNT(*) n'))->groupBy('q.attempt_id')->pluck('n', 'attempt_id');
        $status = DB::table('exam_answer_evaluations as v')->join('exam_attempts as a', 'a.id', '=', 'v.attempt_id')
            ->where('a.exam_id', $examId)->select('v.attempt_id', 'v.status', DB::raw('COUNT(*) n'))->groupBy('v.attempt_id', 'v.status')->get()->groupBy('attempt_id');
        $scripts = DB::table('exam_attempts')->where('exam_id', $examId)->whereIn('status', ['submitted', 'expired'])->orderBy('id')->get(['id', 'desc_pending', 'final_score', 'submitted_at'])
            ->filter(fn ($a) => ($written[$a->id] ?? 0) > 0)
            ->map(function ($a) use ($written, $status) {
                $a->written = (int) $written[$a->id];
                $s = $status->get($a->id, collect())->pluck('n', 'status');
                foreach (['draft', 'submitted', 'approved', 'returned'] as $k) {
                    $a->{$k} = (int) ($s[$k] ?? 0);
                }
                return $a;
            })->values();

        return view('exam.evaluate.exam', compact('actor', 'exam', 'scripts'));
    }

    public function script(int $examId, int $attemptId)
    {
        $actor = ExamActor::evaluator();
        $exam = $this->allowedExam($actor, $examId);
        $attempt = DB::table('exam_attempts')->where('id', $attemptId)->where('exam_id', $examId)->whereIn('status', ['submitted', 'expired'])->first();
        abort_unless($attempt, 404);

        $items = DB::table('exam_attempt_questions as q')
            ->leftJoin('exam_attempt_answers as ans', fn ($j) => $j->on('ans.attempt_id', '=', 'q.attempt_id')->on('ans.question_id', '=', 'q.question_id'))
            ->leftJoin('exam_answer_evaluations as v', fn ($j) => $j->on('v.attempt_id', '=', 'q.attempt_id')->on('v.question_id', '=', 'q.question_id'))
            ->leftJoin('exam_questions as bank', 'bank.id', '=', 'q.question_id')
            ->where('q.attempt_id', $attemptId)->whereNotIn('q.type', self::OBJECTIVE)->orderBy('q.position')
            ->get(['q.question_id', 'q.position', 'q.type', 'q.marks as max_marks', 'q.body', 'bank.explanation', 'ans.answer',
                'v.id as eval_id', 'v.marks', 'v.feedback', 'v.status', 'v.review_note', 'v.examiner_type', 'v.examiner_id']);

        $history = DB::table('exam_evaluation_history as h')->join('exam_answer_evaluations as v', 'v.id', '=', 'h.evaluation_id')
            ->where('v.attempt_id', $attemptId)->orderBy('h.id')->get(['v.question_id', 'h.*'])->groupBy('question_id');

        return view('exam.evaluate.script', compact('actor', 'exam', 'attempt', 'items', 'history'));
    }

    public function mark(Request $request, int $examId, int $attemptId)
    {
        $actor = ExamActor::evaluator();
        $this->allowedExam($actor, $examId);
        $q = DB::table('exam_attempt_questions as q')->join('exam_attempts as a', 'a.id', '=', 'q.attempt_id')
            ->where('a.exam_id', $examId)->where('q.attempt_id', $attemptId)->where('q.question_id', (int) $request->input('question_id'))
            ->whereIn('a.status', ['submitted', 'expired'])->whereNotIn('q.type', self::OBJECTIVE)->first(['q.marks']);
        abort_unless($q, 404);
        $data = $request->validate([
            'question_id' => 'required|integer',
            'marks' => 'required|numeric|min:0|max:' . (float) $q->marks,
            'feedback' => 'nullable|string|max:2000',
            'action' => 'required|in:draft,submit',
        ], ['marks.max' => 'Marks cannot be more than the question carries (' . (float) $q->marks . ').']);

        $existing = DB::table('exam_answer_evaluations')->where('attempt_id', $attemptId)->where('question_id', $data['question_id'])->first();
        if ($existing && $existing->status === 'approved') {
            return back()->with('failed', 'This mark is already approved and locked.');
        }
        if ($existing && $existing->status === 'submitted' && !ExamActor::same($actor, $existing->examiner_type, $existing->examiner_id)) {
            return back()->with('failed', 'Another examiner has submitted this mark. Approve or return it instead.');
        }

        $status = $data['action'] === 'submit' ? 'submitted' : 'draft';
        DB::transaction(function () use ($existing, $data, $attemptId, $actor, $status) {
            if ($existing) {
                DB::table('exam_answer_evaluations')->where('id', $existing->id)->update([
                    'marks' => $data['marks'], 'feedback' => $data['feedback'] ?? null, 'status' => $status, 'review_note' => null,
                    'examiner_type' => $actor['type'], 'examiner_id' => $actor['id'], 'updated_at' => now(),
                ]);
                $id = $existing->id;
            } else {
                $id = DB::table('exam_answer_evaluations')->insertGetId([
                    'attempt_id' => $attemptId, 'question_id' => $data['question_id'], 'marks' => $data['marks'], 'feedback' => $data['feedback'] ?? null,
                    'status' => $status, 'examiner_type' => $actor['type'], 'examiner_id' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            DB::table('exam_evaluation_history')->insert([
                'evaluation_id' => $id, 'old_marks' => $existing->marks ?? null, 'new_marks' => $data['marks'], 'action' => $status,
                'actor_type' => $actor['type'], 'actor_id' => $actor['id'], 'created_at' => now('UTC'),
            ]);
        });
        ExamActor::audit('evaluation.' . $status, 'attempt:' . $attemptId, ['question' => $data['question_id'], 'marks' => $data['marks']]);

        return back()->with('success', $status === 'submitted' ? 'Mark submitted for approval.' : 'Draft mark saved.');
    }

    public function review(Request $request, int $examId, int $attemptId)
    {
        $actor = ExamActor::evaluator();
        abort_unless($actor['manager'], 403, 'Only the admin or an Exam Controller approves marks.');
        $this->allowedExam($actor, $examId);
        $data = $request->validate([
            'evaluation_id' => 'required|integer',
            'decision' => 'required|in:approve,return',
            'note' => 'required_if:decision,return|nullable|string|max:1000',
        ], ['note.required_if' => 'Say why the mark is returned.']);

        $v = DB::table('exam_answer_evaluations')->where('id', $data['evaluation_id'])->where('attempt_id', $attemptId)->first();
        abort_unless($v && $v->status === 'submitted', 409, 'This mark is not waiting for approval.');
        if (ExamActor::same($actor, $v->examiner_type, $v->examiner_id)) {
            return back()->with('failed', 'You gave this mark, so someone else has to approve it.');
        }

        $approve = $data['decision'] === 'approve';
        DB::transaction(function () use ($v, $approve, $actor, $data) {
            DB::table('exam_answer_evaluations')->where('id', $v->id)->update([
                'status' => $approve ? 'approved' : 'returned', 'review_note' => $data['note'] ?? null,
                'approved_by_type' => $approve ? $actor['type'] : null, 'approved_by' => $approve ? $actor['id'] : null,
                'approved_at' => $approve ? now('UTC') : null, 'updated_at' => now(),
            ]);
            DB::table('exam_evaluation_history')->insert([
                'evaluation_id' => $v->id, 'old_marks' => $v->marks, 'new_marks' => $v->marks, 'action' => $approve ? 'approved' : 'returned',
                'actor_type' => $actor['type'], 'actor_id' => $actor['id'], 'note' => $data['note'] ?? null, 'created_at' => now('UTC'),
            ]);
        });
        $this->svc->recomputeFinal($attemptId);
        ExamActor::audit('evaluation.' . ($approve ? 'approved' : 'returned'), 'attempt:' . $attemptId, ['evaluation' => $v->id]);

        return back()->with('success', $approve ? 'Mark approved.' : 'Mark returned to the examiner.');
    }

    // ---------------------------------------------------------------------

    private function visibleExamIds(array $actor): array
    {
        if ($actor['manager']) {
            return DB::table('exam_attempts')->distinct()->pluck('exam_id')->all();
        }

        return DB::table('exam_examiners')->where('staff_id', $actor['id'])->pluck('exam_id')->all();
    }

    private function allowedExam(array $actor, int $examId): object
    {
        $exam = DB::table('exam_exams')->where('id', $examId)->first();
        abort_unless($exam, 404);
        if (!$actor['manager']) {
            abort_unless(DB::table('exam_examiners')->where('exam_id', $examId)->where('staff_id', $actor['id'])->exists(), 403, 'You are not an examiner for this exam.');
        }

        return $exam;
    }
}
