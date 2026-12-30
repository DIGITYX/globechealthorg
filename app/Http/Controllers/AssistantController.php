<?php

namespace App\Http\Controllers;

use App\Models\AssistantQuestion;
use App\Services\AssistantService;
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
