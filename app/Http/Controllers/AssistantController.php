<?php

namespace App\Http\Controllers;

use App\Models\AssistantQuestion;
use App\Services\AssistantService;
use App\Support\CouncilAi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The site assistant's endpoint, and the office's view of what people asked.
 *
 * The answers come from AssistantService, which only reads the Council's own
 * records. This controller adds the two things around it: a throttle, and a
 * log of every question so the office can see what the site fails to answer.
 */
class AssistantController extends Controller
{
    public function ask(Request $request, AssistantService $assistant)
    {
        $data = $request->validate(
            ['question' => 'required|string|min:2|max:500'],
            ['question.required' => 'Please type your question.']
        );

        $result = $assistant->answer($data['question']);

        // A free hosted model may put the same records into a proper sentence.
        // It is given nothing but those records, and if it returns nothing
        // usable the rule-based answer below is what the visitor sees.
        $written = CouncilAi::answer($data['question'], $assistant->records($data['question'], $result));
        if ($written) {
            $result['answer'] = $written['answer'];
            $result['points'] = $written['points'] ?: $result['points'];
            $result['written_by_ai'] = true;
            // 'answered' is deliberately left as the rules found it. It records
            // whether the Council's own records covered the question, which is
            // what the office's gap list is for - a well-written "we do not hold
            // that" must still show up there as a gap.
        }

        AssistantQuestion::create([
            'question' => mb_substr(trim($data['question']), 0, 500),
            'topic' => $result['topic'],
            'course' => $result['course'],
            'answered' => $result['answered'],
            'audience' => $this->audience(),
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'status' => 200,
            'answer' => $result['answer'],
            'points' => $result['points'],
            'links' => $result['links'],
            'answered' => $result['answered'],
            'written_by_ai' => !empty($result['written_by_ai']),
        ]);
    }

    /** Who is asking, coarsely — never a name, an enrollment number or an email. */
    private function audience(): string
    {
        if (Auth::guard('center')->check()) {
            return 'centre';
        }
        if (session()->has('student_enrollment')) {
            return 'student';
        }

        return 'visitor';
    }

    /** The office's list: what people asked, unanswered ones first. */
    public function log(Request $request)
    {
        $only = $request->query('status');

        $rows = AssistantQuestion::query()
            ->when($only === 'unanswered', fn ($q) => $q->where('answered', false))
            ->when($only === 'answered', fn ($q) => $q->where('answered', true))
            ->orderByDesc('id')
            ->limit(500)
            ->get(['id', 'question', 'topic', 'course', 'answered', 'audience', 'created_at']);

        return response()->json([
            'status' => 200,
            'data' => $rows,
            'counts' => [
                'all' => AssistantQuestion::count(),
                'unanswered' => AssistantQuestion::unanswered()->count(),
            ],
        ]);
    }
}
