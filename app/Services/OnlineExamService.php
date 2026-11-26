<?php

namespace App\Services;

use App\Http\Controllers\ExamBuilderController;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The student side of the Online Exam (adapted from ZIP 9's ExamAccess,
 * PaperGenerator and Scoring):
 *  - which published exams a signed-in student is allotted,
 *  - the exam window (opens at start, late entry, closes at end),
 *  - one attempt with a random paper frozen at start,
 *  - autosave with revisions (an older save never overwrites a newer one),
 *  - server-side deadline and MCQ scoring; answer keys never leave the server.
 * Only the exam pages are time-gated; the student portal is always open.
 */
class OnlineExamService
{
    public const SAVE_GRACE_S = 5;
    public const OBJECTIVE = ['mcq_single', 'mcq_multi', 'true_false'];

    public function __construct(private ExamModeService $modes)
    {
    }

    /** The signed-in student from the existing student-login session, or null. */
    public function student(): ?array
    {
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            return null;
        }
        $source = (string) session('student_type');

        return [
            'source' => $source,
            'enrollment_no' => (string) session('student_enrollment'),
            'name' => (string) session('student_name'),
            'mode' => $this->modes->modeFor($source, (string) session('student_enrollment')),
        ];
    }

    public function now(): Carbon
    {
        return now('UTC');
    }

    /** Published exams this student is allotted to that have not ended (plus ended ones they attempted). */
    public function examsFor(array $student): array
    {
        if ($student['mode'] !== ExamModeService::ONLINE) {
            return [];
        }
        $builder = app(ExamBuilderController::class);
        $out = [];
        $exams = DB::table('exam_exams')->where('status', 'published')
            ->where('end_at', '>=', $this->now()->copy()->subDays(30))->orderBy('start_at')->get();
        foreach ($exams as $exam) {
            $allocations = DB::table('exam_allocations')->where('exam_id', $exam->id)->where('status', 'active')->get();
            $mine = collect($builder->eligible($exam, $allocations))
                ->contains(fn ($s) => $s['source'] === $student['source'] && $s['enrollment_no'] === $student['enrollment_no']);
            if (!$mine) {
                continue;
            }
            $attempt = $this->latestAttempt($exam->id, $student);
            if ($attempt) {
                $attempt = $this->expireIfDue($attempt);
            }
            $exam->window = $this->window($exam);
            $exam->attempt = $attempt;
            $out[] = $exam;
        }

        return $out;
    }

    /** not_yet | open | closed (late entry over or exam ended) */
    public function window(object $exam): string
    {
        $now = $this->now();
        $start = Carbon::parse($exam->start_at, 'UTC');
        $end = Carbon::parse($exam->end_at, 'UTC');
        if ($now->lt($start)) {
            return 'not_yet';
        }
        if ($now->gt($end) || $now->gt($start->copy()->addMinutes($exam->late_entry_min))) {
            return 'closed';
        }

        return 'open';
    }

    public function latestAttempt(int $examId, array $student): ?object
    {
        return DB::table('exam_attempts')->where('exam_id', $examId)
            ->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])
            ->orderByDesc('attempt_no')->first();
    }

    /**
     * Start (or resume) the student's attempt. Returns the attempt id; a new
     * session token is stored in this browser session so a second window
     * cannot write answers at the same time.
     */
    public function start(object $exam, array $student): int
    {
        $existing = $this->latestAttempt($exam->id, $student);
        if ($existing) {
            $existing = $this->expireIfDue($existing);
            if ($existing->status !== 'in_progress') {
                throw new RuntimeException('You have already submitted this exam.');
            }
            // Resume: new token; the old window stops working.
            $token = Str::random(48);
            DB::table('exam_attempts')->where('id', $existing->id)->update(['session_token' => $token, 'last_seen_at' => $this->now(), 'updated_at' => now()]);
            $this->event($existing->id, 'session_change', 'med', ['ip' => request()->ip()]);
            session(['oe_tok_' . $existing->id => $token]);

            return (int) $existing->id;
        }

        if ($exam->status !== 'published' || $this->window($exam) !== 'open') {
            throw new RuntimeException('This exam is not open now.');
        }

        $token = Str::random(48);
        $attemptId = DB::transaction(function () use ($exam, $student, $token) {
            $now = $this->now();
            $deadline = $now->copy()->addMinutes($exam->duration_min);
            $end = Carbon::parse($exam->end_at, 'UTC');
            if ($deadline->gt($end)) {
                $deadline = $end;
            }
            $id = DB::table('exam_attempts')->insertGetId([
                'exam_id' => $exam->id, 'student_source' => $student['source'], 'enrollment_no' => $student['enrollment_no'],
                'student_name' => $student['name'], 'attempt_no' => 1, 'status' => 'in_progress',
                'started_at' => $now, 'deadline_at' => $deadline, 'last_seen_at' => $now,
                'session_token' => $token, 'ip' => request()->ip(), 'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->generatePaper($exam, $id);

            return $id;
        });
        session(['oe_tok_' . $attemptId => $token]);

        return $attemptId;
    }

    /** Random paper from the pool rules, frozen into the attempt. Overlap with earlier papers is kept low where the pool allows. */
    private function generatePaper(object $exam, int $attemptId): void
    {
        $rules = DB::table('exam_pool_rules')->where('exam_id', $exam->id)->get();
        if ($rules->isEmpty()) {
            throw new RuntimeException('This exam has no question rules.');
        }
        $pools = [];
        foreach ($rules as $rule) {
            $ids = DB::table('exam_questions')->where('is_current', true)->where('status', 'approved')
                ->where(fn ($w) => $w->whereNull('course_name')->orWhere('course_name', $exam->course_name))
                ->when($rule->type, fn ($q) => $q->where('type', $rule->type))
                ->when($rule->subject, fn ($q) => $q->where('subject', $rule->subject))
                ->when($rule->topic, fn ($q) => $q->where('topic', $rule->topic))
                ->when($rule->difficulty, fn ($q) => $q->where('difficulty', $rule->difficulty))
                ->pluck('id')->all();
            if (count($ids) < $rule->pick_count) {
                throw new RuntimeException('The question pool for this exam is too small. Please contact the exam office.');
            }
            $pools[] = [$ids, (int) $rule->pick_count];
        }

        $previous = DB::table('exam_attempt_questions as q')->join('exam_attempts as a', 'a.id', '=', 'q.attempt_id')
            ->where('a.exam_id', $exam->id)->where('a.id', '!=', $attemptId)->orderByDesc('a.id')->limit(4000)
            ->get(['q.attempt_id', 'q.question_id'])->groupBy('attempt_id')->map(fn ($g) => $g->pluck('question_id')->all());

        $best = null;
        $bestOverlap = 101;
        for ($try = 0; $try < 25; $try++) {
            $pick = [];
            foreach ($pools as [$ids, $n]) {
                $free = array_values(array_diff($ids, $pick));
                shuffle($free);
                $pick = array_merge($pick, array_slice($free, 0, $n));
            }
            $overlap = 0;
            foreach ($previous as $other) {
                $overlap = max($overlap, count(array_intersect($pick, $other)) * 100 / max(1, count($pick)));
            }
            if ($overlap < $bestOverlap) {
                $best = $pick;
                $bestOverlap = $overlap;
            }
            if ($overlap <= $exam->max_overlap_pct) {
                break;
            }
        }

        $questions = DB::table('exam_questions')->whereIn('id', $best)->get()->keyBy('id');
        $options = DB::table('exam_question_options')->whereIn('question_id', $best)->orderBy('position')->get()->groupBy('question_id');
        shuffle($best);
        foreach ($best as $pos => $qid) {
            $q = $questions[$qid];
            $opts = null;
            if (in_array($q->type, self::OBJECTIVE, true)) {
                $list = ($options[$qid] ?? collect())->map(fn ($o) => ['id' => (int) $o->id, 'label' => $o->label])->values()->all();
                if ($exam->shuffle_options && $q->type !== 'true_false') {
                    shuffle($list);
                }
                $opts = json_encode($list);
            }
            DB::table('exam_attempt_questions')->insert([
                'attempt_id' => $attemptId, 'question_id' => $qid, 'question_version' => $q->version, 'position' => $pos,
                'type' => $q->type, 'marks' => $q->marks, 'body' => $q->body, 'options' => $opts,
            ]);
        }
        DB::table('exam_attempts')->where('id', $attemptId)->update(['overlap_pct' => round($bestOverlap, 1)]);
    }

    /** The attempt if it belongs to this student; aborts otherwise. */
    public function ownAttempt(int $attemptId, array $student): object
    {
        $a = DB::table('exam_attempts')->where('id', $attemptId)->first();
        abort_unless($a && $a->student_source === $student['source'] && $a->enrollment_no === $student['enrollment_no'], 404);

        return $a;
    }

    public function tokenOk(object $attempt): bool
    {
        return hash_equals((string) $attempt->session_token, (string) session('oe_tok_' . $attempt->id, ''));
    }

    public function remainingSeconds(object $attempt): int
    {
        return max(0, Carbon::parse($attempt->deadline_at, 'UTC')->getTimestamp() - $this->now()->getTimestamp());
    }

    /** The paper as the student sees it: no correct answers, no question-bank ids beyond what is needed to save. */
    public function paper(object $attempt): array
    {
        $answers = DB::table('exam_attempt_answers')->where('attempt_id', $attempt->id)->get()->keyBy('question_id');

        return DB::table('exam_attempt_questions')->where('attempt_id', $attempt->id)->orderBy('position')->get()
            ->map(fn ($q) => [
                'id' => (int) $q->question_id,
                'n' => $q->position + 1,
                'type' => $q->type,
                'marks' => (float) $q->marks,
                'body' => $q->body,
                'options' => $q->options ? json_decode($q->options, true) : null,
                'answer' => isset($answers[$q->question_id]) ? json_decode($answers[$q->question_id]->answer, true) : null,
                'flagged' => isset($answers[$q->question_id]) && (bool) $answers[$q->question_id]->flagged,
                'rev' => isset($answers[$q->question_id]) ? (int) $answers[$q->question_id]->revision : 0,
            ])->all();
    }

    /** Save one answer. Returns ['ok'=>true,'rev'=>n] or ['ok'=>true,'stale'=>true]. */
    public function save(object $attempt, int $questionId, $answer, bool $flagged, int $rev): array
    {
        if ($attempt->status !== 'in_progress' || $this->remainingSeconds($attempt) + self::SAVE_GRACE_S <= 0) {
            throw new RuntimeException('Time is over. Your answers saved so far have been submitted.');
        }
        $q = DB::table('exam_attempt_questions')->where('attempt_id', $attempt->id)->where('question_id', $questionId)->first();
        abort_unless($q, 422, 'This question is not in your paper.');

        if (in_array($q->type, self::OBJECTIVE, true)) {
            $allowed = collect(json_decode($q->options ?? '[]', true))->pluck('id')->map(fn ($v) => (int) $v)->all();
            $picked = array_values(array_unique(array_map('intval', (array) ($answer ?? []))));
            if (array_diff($picked, $allowed)) {
                abort(422, 'Invalid option.');
            }
            if ($q->type !== 'mcq_multi' && count($picked) > 1) {
                abort(422, 'Choose one answer.');
            }
            $value = $picked;
        } else {
            $value = ['text' => Str::limit((string) ($answer['text'] ?? ''), 20000, '')];
        }

        return DB::transaction(function () use ($attempt, $questionId, $value, $flagged, $rev) {
            $row = DB::table('exam_attempt_answers')->where('attempt_id', $attempt->id)->where('question_id', $questionId)->lockForUpdate()->first();
            if ($row && $rev <= $row->revision) {
                return ['ok' => true, 'stale' => true, 'rev' => (int) $row->revision];
            }
            $data = ['answer' => json_encode($value), 'flagged' => $flagged, 'revision' => $rev, 'saved_at' => $this->now()];
            if ($row) {
                DB::table('exam_attempt_answers')->where('id', $row->id)->update($data);
            } else {
                DB::table('exam_attempt_answers')->insert($data + ['attempt_id' => $attempt->id, 'question_id' => $questionId]);
            }
            DB::table('exam_attempts')->where('id', $attempt->id)->update(['last_seen_at' => $this->now()]);

            return ['ok' => true, 'rev' => $rev];
        });
    }

    public function event(int $attemptId, string $type, string $severity = 'low', array $meta = []): void
    {
        DB::table('exam_proctor_events')->insert(['attempt_id' => $attemptId, 'type' => Str::limit($type, 32, ''), 'severity' => $severity, 'meta' => $meta ? json_encode($meta) : null, 'created_at' => $this->now()]);
    }

    public function expireIfDue(object $attempt): object
    {
        if ($attempt->status === 'in_progress' && $this->remainingSeconds($attempt) + self::SAVE_GRACE_S <= 0) {
            $this->finalize((int) $attempt->id, 'expired');
            $attempt = DB::table('exam_attempts')->where('id', $attempt->id)->first();
        }

        return $attempt;
    }

    /**
     * After written answers are marked: final score = MCQ score + approved
     * written marks, set only when every written answer is approved.
     */
    public function recomputeFinal(int $attemptId): void
    {
        $a = DB::table('exam_attempts')->where('id', $attemptId)->first();
        if (!$a || $a->status === 'in_progress') {
            return;
        }
        $written = DB::table('exam_attempt_questions')->where('attempt_id', $attemptId)->whereNotIn('type', self::OBJECTIVE)->pluck('question_id');
        $approved = DB::table('exam_answer_evaluations')->where('attempt_id', $attemptId)->whereIn('question_id', $written)->where('status', 'approved');
        $pending = $written->count() - (clone $approved)->count();
        $final = $pending === 0 ? round((float) $a->mcq_score + (float) $approved->sum('marks'), 2) : null;
        DB::table('exam_attempts')->where('id', $attemptId)->update(['desc_pending' => $pending, 'final_score' => $final, 'updated_at' => now()]);
    }

    /** Server scoring. Idempotent: only an in-progress attempt is finalised, once. */
    public function finalize(int $attemptId, string $as = 'submitted'): void
    {
        $done = false;
        DB::transaction(function () use ($attemptId, $as, &$done) {
            $a = DB::table('exam_attempts')->where('id', $attemptId)->lockForUpdate()->first();
            if (!$a || $a->status !== 'in_progress') {
                return;
            }
            $negative = (float) DB::table('exam_exams')->where('id', $a->exam_id)->value('negative_marking');
            $rows = DB::table('exam_attempt_questions')->where('attempt_id', $attemptId)->get(['question_id', 'marks', 'type']);
            $answers = DB::table('exam_attempt_answers')->where('attempt_id', $attemptId)->pluck('answer', 'question_id');
            $right = DB::table('exam_question_options')->whereIn('question_id', $rows->pluck('question_id'))->where('is_correct', true)->get()->groupBy('question_id');

            $score = 0.0;
            $correct = $wrong = $blank = $pending = 0;
            foreach ($rows as $r) {
                if (!in_array($r->type, self::OBJECTIVE, true)) {
                    $pending++;
                    continue;
                }
                $given = isset($answers[$r->question_id]) ? json_decode($answers[$r->question_id], true) : [];
                $given = array_map('intval', is_array($given) ? $given : []);
                if (!$given) {
                    $blank++;
                    continue;
                }
                $key = ($right[$r->question_id] ?? collect())->pluck('id')->map(fn ($v) => (int) $v)->all();
                sort($key);
                sort($given);
                if ($given === $key) {
                    $score += (float) $r->marks;
                    $correct++;
                } else {
                    $score -= (float) $r->marks * $negative;
                    $wrong++;
                }
            }
            DB::table('exam_attempts')->where('id', $attemptId)->update([
                'status' => $as, 'submitted_at' => $this->now(), 'session_token' => null,
                'mcq_score' => round($score, 2), 'final_score' => $pending === 0 ? round($score, 2) : null,
                'correct_count' => $correct, 'incorrect_count' => $wrong, 'unanswered_count' => $blank, 'desc_pending' => $pending,
                'updated_at' => now(),
            ]);
            $done = true;
        });
        if ($done) {
            \App\Support\ExamMailer::submitted($attemptId);
        }
    }
}
