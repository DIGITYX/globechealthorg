<?php

namespace App\Http\Controllers;

use App\Services\OnlineExamService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Student side of the Online Exam Portal (header button "Online Exam"). */
class StudentExamController extends Controller
{
    public function __construct(private OnlineExamService $svc)
    {
    }

    public function index()
    {
        \App\Support\ExamMailer::tick();
        $student = $this->svc->student();
        if (!$student) {
            session(['student_return' => route('online-exam')]);
        }

        return view('studentsupport.online-exam.index', [
            'student' => $student,
            'exams' => $student ? $this->svc->examsFor($student) : [],
            'now' => $this->svc->now(),
        ]);
    }

    public function start(int $examId)
    {
        $student = $this->requireStudent();
        $exam = DB::table('exam_exams')->where('id', $examId)->first();
        abort_unless($exam, 404);
        $mine = collect($this->svc->examsFor($student))->contains(fn ($e) => (int) $e->id === $examId);
        if (!$mine) {
            return redirect()->route('online-exam')->with('error', 'This exam is not assigned to you.');
        }
        try {
            $attemptId = $this->svc->start($exam, $student);
        } catch (RuntimeException $e) {
            return redirect()->route('online-exam')->with('error', $e->getMessage());
        }

        return redirect()->route('online-exam-take', $attemptId);
    }

    public function take(int $attemptId)
    {
        $student = $this->requireStudent();
        $attempt = $this->svc->expireIfDue($this->svc->ownAttempt($attemptId, $student));
        if ($attempt->status !== 'in_progress') {
            return redirect()->route('online-exam-results')->with('success', 'Your exam has been submitted.');
        }
        if (!$this->svc->tokenOk($attempt)) {
            return redirect()->route('online-exam')->with('error', 'This exam is open in another window. Use "Resume" to continue here.');
        }
        $exam = DB::table('exam_exams')->where('id', $attempt->exam_id)->first();

        return view('studentsupport.online-exam.take', compact('attempt', 'exam', 'student'));
    }

    public function paper(int $attemptId)
    {
        $attempt = $this->liveAttempt($attemptId);

        return response()->json([
            'remaining_s' => $this->svc->remainingSeconds($attempt),
            'questions' => $this->svc->paper($attempt),
        ])->header('Cache-Control', 'no-store');
    }

    public function save(Request $request, int $attemptId)
    {
        $attempt = $this->liveAttempt($attemptId);
        $data = $request->validate([
            'question_id' => 'required|integer',
            'answer' => 'nullable',
            'flagged' => 'nullable|boolean',
            'rev' => 'required|integer|min:1',
        ]);
        try {
            $res = $this->svc->save($attempt, (int) $data['question_id'], $data['answer'] ?? null, (bool) ($data['flagged'] ?? false), (int) $data['rev']);
        } catch (RuntimeException $e) {
            $this->svc->finalize((int) $attempt->id, 'expired');
            return response()->json(['ok' => false, 'ended' => true, 'message' => $e->getMessage()], 409);
        }

        return response()->json($res + ['remaining_s' => $this->svc->remainingSeconds($attempt)]);
    }

    public function ping(int $attemptId)
    {
        $attempt = $this->liveAttempt($attemptId);
        DB::table('exam_attempts')->where('id', $attempt->id)->update(['last_seen_at' => $this->svc->now()]);

        return response()->json(['remaining_s' => $this->svc->remainingSeconds($attempt)]);
    }

    public function event(Request $request, int $attemptId)
    {
        $attempt = $this->liveAttempt($attemptId);
        $data = $request->validate(['type' => 'required|in:tab_hidden,window_blur,fullscreen_exit,copy_paste,offline', 'seconds' => 'nullable|integer|min:0|max:86400']);
        $severity = in_array($data['type'], ['tab_hidden', 'fullscreen_exit'], true) ? 'med' : 'low';
        $this->svc->event((int) $attempt->id, $data['type'], $severity, ['seconds' => $data['seconds'] ?? null]);

        return response()->json(['ok' => true]);
    }

    public function submit(int $attemptId)
    {
        $student = $this->requireStudent();
        $attempt = $this->svc->ownAttempt($attemptId, $student);
        abort_unless($this->svc->tokenOk($attempt) || $attempt->status !== 'in_progress', 409, 'This exam is open in another window.');
        $this->svc->finalize((int) $attempt->id, 'submitted');

        return response()->json(['ok' => true, 'redirect' => route('online-exam-results')]);
    }

    public function results()
    {
        $student = $this->svc->student();
        if (!$student) {
            session(['student_return' => route('online-exam-results')]);
        }
        $attempts = collect();
        if ($student) {
            // Close any attempt whose time ran out before listing.
            DB::table('exam_attempts')->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])
                ->where('status', 'in_progress')->get()->each(fn ($a) => $this->svc->expireIfDue($a));
            $attempts = DB::table('exam_attempts as a')->join('exam_exams as e', 'e.id', '=', 'a.exam_id')
                ->where('a.student_source', $student['source'])->where('a.enrollment_no', $student['enrollment_no'])
                ->orderByDesc('a.started_at')
                ->get(['a.*', 'e.title', 'e.code', 'e.course_name', 'e.pass_marks', 'e.result_released_at']);
        }

        return view('studentsupport.online-exam.results', compact('student', 'attempts'));
    }

    // ---------------------------------------------------------------------

    private function requireStudent(): array
    {
        $student = $this->svc->student();
        if (!$student) {
            session(['student_return' => route('online-exam')]);
            abort(redirect()->route('Studentlogin')->with('failed', 'Please sign in with your student login to open the Online Exam Portal.'));
        }

        return $student;
    }

    /** Own, in-progress, this-window attempt for the JSON endpoints. */
    private function liveAttempt(int $attemptId): object
    {
        $student = $this->svc->student();
        abort_unless($student, 401, 'Please sign in again.');
        $attempt = $this->svc->expireIfDue($this->svc->ownAttempt($attemptId, $student));
        if ($attempt->status !== 'in_progress') {
            abort(response()->json(['ok' => false, 'ended' => true, 'message' => 'Your exam has been submitted.', 'redirect' => route('online-exam-results')], 409));
        }
        if (!$this->svc->tokenOk($attempt)) {
            abort(response()->json(['ok' => false, 'message' => 'This exam is open in another window or device.'], 409));
        }

        return $attempt;
    }
}
