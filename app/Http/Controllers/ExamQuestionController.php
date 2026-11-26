<?php

namespace App\Http\Controllers;

use App\Support\ExamActor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Question bank with maker-checker approval.
 *  - Anyone managing exams writes a question as a draft and sends it for approval.
 *  - A different person approves or rejects it (never the author).
 *  - An approved question is never edited in place: "revise" makes a new
 *    version (draft) and the old one stays for papers already given.
 */
class ExamQuestionController extends Controller
{
    public const TYPES = [
        'mcq_single' => 'MCQ — one correct answer',
        'mcq_multi' => 'MCQ — more than one correct answer',
        'true_false' => 'True / False',
        'short' => 'Short answer (examiner marks)',
        'long' => 'Long answer / essay (examiner marks)',
    ];
    public const DIFFICULTY = ['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'];
    public const STATUS = ['draft' => 'Draft', 'pending' => 'Waiting for approval', 'approved' => 'Approved', 'rejected' => 'Rejected', 'retired' => 'Retired'];

    public function index(Request $request)
    {
        $actor = ExamActor::current();
        $q = DB::table('exam_questions')->where('is_current', true);
        foreach (['status', 'course_name', 'difficulty', 'type'] as $f) {
            if ($request->filled($f)) {
                $q->where($f, $request->query($f));
            }
        }
        if ($request->filled('search')) {
            $s = '%' . $request->query('search') . '%';
            $q->where(fn ($w) => $w->where('body', 'like', $s)->orWhere('topic', 'like', $s)->orWhere('subject', 'like', $s));
        }
        $questions = $q->orderByRaw("FIELD(status,'pending','draft','rejected','approved','retired')")->orderByDesc('id')->paginate(25)->withQueryString();

        $counts = DB::table('exam_questions')->where('is_current', true)->select('status', DB::raw('COUNT(*) n'))->groupBy('status')->pluck('n', 'status');
        $awaitingMe = DB::table('exam_questions')->where('is_current', true)->where('status', 'pending')
            ->where(fn ($w) => $w->where('created_by_type', '!=', $actor['type'])->orWhere('created_by', '!=', $actor['id']))->count();

        return view('exam.questions.index', [
            'actor' => $actor,
            'questions' => $questions,
            'counts' => $counts,
            'awaitingMe' => $awaitingMe,
            'courses' => $this->courses(),
            'filters' => $request->only(['status', 'course_name', 'difficulty', 'type', 'search']),
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        $question = $this->findCurrent($id);
        $actor = ExamActor::current();
        abort_unless(in_array($question->status, ['draft', 'rejected'], true), 403, 'Only drafts and rejected questions can be edited. Revise an approved question to make a new version.');
        abort_unless(ExamActor::same($actor, $question->created_by_type, $question->created_by), 403, 'Only the author can edit this draft.');

        return $this->form($question);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $actor = ExamActor::current();

        $id = DB::transaction(function () use ($data, $actor) {
            $id = DB::table('exam_questions')->insertGetId($this->row($data) + [
                'version' => 1, 'is_current' => true, 'status' => $data['submit'] ? 'pending' : 'draft',
                'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->saveOptions($id, $data);
            return $id;
        });

        ExamActor::audit('question.created', 'question:' . $id, ['submitted' => (bool) $data['submit']]);

        return redirect()->route('exam-questions')->with('success', $data['submit'] ? 'Question sent for approval.' : 'Draft saved.');
    }

    public function update(Request $request, int $id)
    {
        $question = $this->findCurrent($id);
        $actor = ExamActor::current();
        abort_unless(in_array($question->status, ['draft', 'rejected'], true) && ExamActor::same($actor, $question->created_by_type, $question->created_by), 403);
        $data = $this->validated($request);

        DB::transaction(function () use ($id, $data) {
            DB::table('exam_questions')->where('id', $id)->update($this->row($data) + [
                'status' => $data['submit'] ? 'pending' : 'draft', 'review_note' => null, 'updated_at' => now(),
            ]);
            DB::table('exam_question_options')->where('question_id', $id)->delete();
            $this->saveOptions($id, $data);
        });

        ExamActor::audit('question.updated', 'question:' . $id, ['submitted' => (bool) $data['submit']]);

        return redirect()->route('exam-questions')->with('success', $data['submit'] ? 'Question sent for approval.' : 'Draft saved.');
    }

    public function review(Request $request, int $id)
    {
        $question = $this->findCurrent($id);
        $actor = ExamActor::current();
        $data = $request->validate([
            'decision' => 'required|in:approve,reject',
            'note' => 'required_if:decision,reject|nullable|string|max:1000',
        ], ['note.required_if' => 'Say why the question is rejected, so the author can fix it.']);

        abort_unless($question->status === 'pending', 409, 'This question is not waiting for approval.');
        if (ExamActor::same($actor, $question->created_by_type, $question->created_by)) {
            return back()->with('failed', 'You wrote this question, so someone else has to approve it.');
        }

        DB::transaction(function () use ($question, $data, $actor) {
            DB::table('exam_questions')->where('id', $question->id)->update([
                'status' => $data['decision'] === 'approve' ? 'approved' : 'rejected',
                'review_note' => $data['note'] ?? null,
                'reviewed_by_type' => $actor['type'], 'reviewed_by' => $actor['id'], 'reviewed_at' => now(), 'updated_at' => now(),
            ]);
            // Approving a new version retires the version it replaces.
            if ($data['decision'] === 'approve' && $question->parent_id) {
                DB::table('exam_questions')->where('id', $question->parent_id)->update(['is_current' => false, 'status' => 'retired', 'updated_at' => now()]);
            }
        });

        ExamActor::audit('question.' . ($data['decision'] === 'approve' ? 'approved' : 'rejected'), 'question:' . $question->id, ['note' => $data['note'] ?? null]);

        return back()->with('success', $data['decision'] === 'approve' ? 'Question approved.' : 'Question rejected and returned to the author.');
    }

    /** Make an editable new version of an approved question; the approved one stays in use until the new one is approved. */
    public function revise(int $id)
    {
        $question = $this->findCurrent($id);
        abort_unless($question->status === 'approved', 409, 'Only approved questions are revised.');
        $actor = ExamActor::current();
        if (DB::table('exam_questions')->where('parent_id', $question->id)->whereIn('status', ['draft', 'pending', 'rejected'])->exists()) {
            return back()->with('failed', 'A new version of this question is already being prepared.');
        }

        $newId = DB::transaction(function () use ($question, $actor) {
            $copy = (array) $question;
            unset($copy['id']);
            $newId = DB::table('exam_questions')->insertGetId(array_merge($copy, [
                'version' => $question->version + 1, 'parent_id' => $question->id, 'is_current' => true, 'status' => 'draft',
                'review_note' => null, 'reviewed_by_type' => null, 'reviewed_by' => null, 'reviewed_at' => null,
                'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
            ]));
            foreach (DB::table('exam_question_options')->where('question_id', $question->id)->orderBy('position')->get() as $o) {
                DB::table('exam_question_options')->insert(['question_id' => $newId, 'label' => $o->label, 'is_correct' => $o->is_correct, 'position' => $o->position]);
            }
            return $newId;
        });

        ExamActor::audit('question.revision_started', 'question:' . $newId, ['from' => $question->id]);

        return redirect()->route('exam-questions-edit', $newId)->with('success', 'New version created as a draft. The approved version stays in use until this one is approved.');
    }

    public function retire(int $id)
    {
        $question = $this->findCurrent($id);
        abort_unless(in_array($question->status, ['approved', 'draft', 'rejected'], true), 409);
        DB::table('exam_questions')->where('id', $id)->update(['status' => 'retired', 'updated_at' => now()]);
        ExamActor::audit('question.retired', 'question:' . $id);

        return back()->with('success', 'Question retired. It will not be used in new papers.');
    }

    // ---------------------------------------------------------------------

    private function form(?object $question)
    {
        $actor = ExamActor::current();

        return view('exam.questions.form', [
            'actor' => $actor,
            'question' => $question,
            'options' => $question ? DB::table('exam_question_options')->where('question_id', $question->id)->orderBy('position')->get() : collect(),
            'courses' => $this->courses(),
            'types' => self::TYPES,
            'difficulty' => self::DIFFICULTY,
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'course_name' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:120',
            'topic' => 'nullable|string|max:120',
            'difficulty' => ['required', Rule::in(array_keys(self::DIFFICULTY))],
            'marks' => 'required|numeric|min:0.25|max:100',
            'body' => 'required|string|min:5|max:5000',
            'explanation' => 'nullable|string|max:3000',
            'options' => 'array|max:8',
            'options.*' => 'nullable|string|max:1000',
            'correct' => 'array',
            'correct.*' => 'integer|min:0|max:7',
            'submit' => 'nullable|boolean',
        ], ['body.required' => 'Write the question.']);

        $data['submit'] = (bool) ($data['submit'] ?? false);
        $opts = [];
        if ($data['type'] === 'true_false') {
            $opts = [['label' => 'True', 'correct' => in_array(0, $data['correct'] ?? [])], ['label' => 'False', 'correct' => in_array(1, $data['correct'] ?? [])]];
        } elseif (in_array($data['type'], ['mcq_single', 'mcq_multi'], true)) {
            foreach (($data['options'] ?? []) as $i => $label) {
                if (trim((string) $label) !== '') {
                    $opts[] = ['label' => trim($label), 'correct' => in_array((int) $i, array_map('intval', $data['correct'] ?? []), true)];
                }
            }
        }

        if (in_array($data['type'], ['mcq_single', 'mcq_multi', 'true_false'], true)) {
            $right = count(array_filter($opts, fn ($o) => $o['correct']));
            if (count($opts) < 2) {
                throw ValidationException::withMessages(['options' => 'Give at least two answer options.']);
            }
            if ($right === 0) {
                throw ValidationException::withMessages(['correct' => 'Mark the correct answer.']);
            }
            if ($data['type'] !== 'mcq_multi' && $right > 1) {
                throw ValidationException::withMessages(['correct' => 'This type has exactly one correct answer.']);
            }
        }
        $data['clean_options'] = $opts;

        return $data;
    }

    private function row(array $d): array
    {
        return [
            'type' => $d['type'], 'course_name' => $d['course_name'] ?: null, 'subject' => $d['subject'] ?: null,
            'topic' => $d['topic'] ?: null, 'difficulty' => $d['difficulty'], 'marks' => $d['marks'],
            'body' => $d['body'], 'explanation' => $d['explanation'] ?: null,
        ];
    }

    private function saveOptions(int $questionId, array $d): void
    {
        foreach ($d['clean_options'] as $i => $o) {
            DB::table('exam_question_options')->insert(['question_id' => $questionId, 'label' => $o['label'], 'is_correct' => $o['correct'], 'position' => $i]);
        }
    }

    private function findCurrent(int $id): object
    {
        $q = DB::table('exam_questions')->where('id', $id)->first();
        abort_unless($q, 404);

        return $q;
    }

    private function courses()
    {
        return DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')->unique()->values();
    }
}
