<?php

namespace App\Http\Controllers;

use App\Support\ExamActor;
use App\Support\Helpdesk;
use App\Support\LocalAi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** AI helper (admin and staff): drafts from the local model, always checked by a person. */
class AiController extends Controller
{
    public const KINDS = ['mcq', 'notice', 'reply', 'simplify', 'doubt', 'support'];

    public function page()
    {
        $actor = LocalAi::actor();
        abort_unless($actor, 403);

        return view('ai.helper', [
            'actor' => $actor, 'up' => LocalAi::available(), 'canSave' => ExamActor::current() !== null,
            'courses' => DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')->unique()->values(),
            'recent' => DB::table('ai_jobs')->where('by_type', $actor['type'])->where('by_id', $actor['id'])->whereIn('kind', ['notice', 'reply', 'simplify'])
                ->where('status', 'done')->orderByDesc('id')->limit(8)->get(['id', 'kind', 'input', 'output', 'created_at']),
        ]);
    }

    public function run(Request $request)
    {
        $actor = LocalAi::actor();
        abort_unless($actor, 403);
        $kind = $request->validate(['kind' => ['required', Rule::in(self::KINDS)]])['kind'];
        $in = match ($kind) {
            'mcq' => $request->validate(['course' => 'nullable|string|max:250', 'topic' => 'required|string|min:3|max:200', 'difficulty' => 'required|in:easy,medium,hard',
                'count' => 'required|integer|min:1|max:8', 'source' => 'nullable|string|max:6000']),
            'notice' => $request->validate(['audience' => 'required|string|max:150', 'topic' => 'required|string|min:5|max:500', 'points' => 'nullable|string|max:1500', 'language' => 'required|in:english,bengali,hindi']),
            'reply' => $request->validate(['message' => 'required|string|min:5|max:3000', 'points' => 'nullable|string|max:1000', 'language' => 'required|in:english,bengali,hindi']),
            'simplify' => $request->validate(['text' => 'required|string|min:10|max:4000', 'language' => 'required|in:english,bengali,hindi']),
            'doubt' => $this->doubtInput((int) $request->input('id')),
            'support' => $this->supportInput((int) $request->input('id')),
        };
        if (LocalAi::touchesNios(...array_map('strval', array_values($in)))) {
            return response()->json(['message' => 'The AI does not write NIOS material. NIOS content must come only from NIOS itself.'], 422);
        }
        if (!LocalAi::available()) {
            return response()->json(['message' => 'The AI is not running on the server right now. Please try later.'], 503);
        }
        LocalAi::reapStale();
        $mine = DB::table('ai_jobs')->where('by_type', $actor['type'])->where('by_id', $actor['id']);
        if ((clone $mine)->where('created_at', '>=', now('UTC')->subHour())->count() >= LocalAi::PER_HOUR) {
            return response()->json(['message' => 'You have used the AI ' . LocalAi::PER_HOUR . ' times in the last hour. Please wait a little.'], 429);
        }
        if (DB::table('ai_jobs')->whereIn('status', ['queued', 'running'])->count() >= LocalAi::MAX_RUNNING) {
            return response()->json(['message' => 'The AI is busy with another request. Please try again in a minute.', 'busy' => true], 429);
        }
        $id = DB::table('ai_jobs')->insertGetId(['kind' => $kind, 'input' => json_encode($in, JSON_UNESCAPED_UNICODE), 'status' => 'queued',
            'by_type' => $actor['type'], 'by_id' => $actor['id'], 'created_at' => now('UTC')]);
        // The answer goes back at once; the model works after the response is sent (PHP-FPM), and the page polls.
        app()->terminating(fn () => LocalAi::run($id));

        return response()->json(['id' => $id, 'poll' => route('ai-job', $id)]);
    }

    public function job(int $id)
    {
        $actor = LocalAi::actor();
        abort_unless($actor, 403);
        LocalAi::reapStale();
        $j = DB::table('ai_jobs')->where('id', $id)->where('by_type', $actor['type'])->where('by_id', $actor['id'])->first();
        abort_unless($j, 404);
        $out = ['status' => $j->status, 'error' => $j->error, 'seconds' => $j->seconds];
        if ($j->status === 'done') {
            $out += $j->kind === 'mcq' ? ['questions' => json_decode($j->output, true)['questions'] ?? []] : ['text' => $j->output];
        }

        return response()->json($out);
    }

    /** Chosen AI questions go into the question bank as drafts (they still need approval). */
    public function saveQuestions(Request $request)
    {
        $actor = ExamActor::current();
        abort_unless($actor, 403, 'Only the admin or the Exam Controller can add to the question bank.');
        $data = $request->validate([
            'course' => 'nullable|string|max:250', 'topic' => 'nullable|string|max:200', 'difficulty' => 'required|in:easy,medium,hard',
            'questions' => 'required|array|min:1|max:8', 'questions.*.question' => 'required|string|min:5|max:2000', 'questions.*.options' => 'required|array|size:4',
            'questions.*.options.*' => 'required|string|max:500', 'questions.*.answer' => 'required|integer|min:0|max:3', 'questions.*.explanation' => 'nullable|string|max:2000',
        ]);
        if (LocalAi::touchesNios((string) ($data['course'] ?? ''), (string) ($data['topic'] ?? ''))) {
            return response()->json(['message' => 'NIOS questions must come only from NIOS.'], 422);
        }
        $ids = DB::transaction(function () use ($data, $actor) {
            $ids = [];
            foreach ($data['questions'] as $q) {
                $id = DB::table('exam_questions')->insertGetId([
                    'type' => 'mcq_single', 'course_name' => $data['course'] ?: null, 'topic' => $data['topic'] ?: null, 'difficulty' => $data['difficulty'], 'marks' => 1,
                    'body' => trim($q['question']), 'explanation' => trim((string) ($q['explanation'] ?? '')) ?: null, 'version' => 1, 'is_current' => true, 'status' => 'draft',
                    'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
                ]);
                foreach (array_values($q['options']) as $i => $label) {
                    DB::table('exam_question_options')->insert(['question_id' => $id, 'label' => trim($label), 'is_correct' => $i === (int) $q['answer'], 'position' => $i]);
                }
                $ids[] = $id;
            }

            return $ids;
        });
        ExamActor::audit('question.created', 'questions:' . implode(',', $ids), ['ai_draft' => true, 'count' => count($ids)]);

        return response()->json(['saved' => count($ids), 'message' => count($ids) . ' question(s) saved as drafts in the question bank. Check each one and send it for approval.', 'bank' => route('exam-questions')]);
    }

    private function doubtInput(int $id): array
    {
        abort_unless(OnlineClassController::actor(), 403);
        $d = DB::table('doubts')->where('id', $id)->first();
        abort_unless($d, 404);
        $body = DB::table('doubt_messages')->where('doubt_id', $id)->orderBy('id')->limit(6)->get()
            ->map(fn ($m) => ($m->author_type === 'student' ? 'Student: ' : 'Teacher: ') . mb_substr($m->body, 0, 1200))->implode("\n");

        return ['course' => (string) $d->course_name, 'subject' => (string) $d->subject, 'title' => $d->title, 'body' => $body];
    }

    private function supportInput(int $id): array
    {
        $actor = Helpdesk::deskActor();
        abort_unless($actor, 403);
        $t = DB::table('support_tickets')->where('id', $id)->first();
        abort_unless($t && Helpdesk::canSee($actor, $t), 404);
        $thread = DB::table('support_messages')->where('ticket_id', $id)->where('internal', false)->orderBy('id')->limit(8)->get()
            ->map(fn ($m) => ($m->author_type === 'staff' || $m->author_type === 'admin' ? 'Office: ' : 'Them: ') . mb_substr($m->body, 0, 1000))->implode("\n");

        return ['category' => Helpdesk::CATEGORIES[$t->category][0] ?? $t->category, 'subject' => $t->subject, 'thread' => $thread];
    }
}
