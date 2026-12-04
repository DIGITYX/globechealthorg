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

        // The site blocks the camera everywhere (SecurityHeaders); only the exam page may use it, for invigilation.
        return response()->view('studentsupport.online-exam.take', compact('attempt', 'exam', 'student'))
            ->header('Permissions-Policy', ($exam->require_webcam ? 'camera=(self)' : 'camera=()') . ', microphone=(), geolocation=()');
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

    /** Heartbeat every 30 s: camera state and face count for the invigilator; returns warnings to show. */
    public function ping(Request $request, int $attemptId)
    {
        $attempt = $this->liveAttempt($attemptId);
        $data = $request->validate(['cam' => 'nullable|in:on,off,denied,none', 'faces' => 'nullable|integer|min:0|max:20']);
        $update = ['last_seen_at' => $this->svc->now()];
        if (!empty($data['cam'])) {
            $update['cam_state'] = $data['cam'];
            $update['last_faces'] = $data['cam'] === 'on' ? ($data['faces'] ?? null) : null;
        }
        DB::table('exam_attempts')->where('id', $attempt->id)->update($update);

        $warnings = DB::table('exam_proctor_notes')->where('attempt_id', $attempt->id)->where('kind', 'warning')->whereNull('seen_at')->orderBy('id')->get(['id', 'body']);
        if ($warnings->isNotEmpty()) {
            DB::table('exam_proctor_notes')->whereIn('id', $warnings->pluck('id'))->update(['seen_at' => $this->svc->now()]);
        }

        return response()->json(['remaining_s' => $this->svc->remainingSeconds($attempt), 'warnings' => $warnings->pluck('body')]);
    }

    /**
     * Webcam photo. The page sends one only at the start and when there is a
     * signal (no face, more than one face, back from another tab, camera back).
     * Stored on the private disk; deleted 30 days after results are released.
     */
    public function snap(Request $request, int $attemptId)
    {
        $attempt = $this->liveAttempt($attemptId);
        $data = $request->validate([
            'photo' => 'required|file|mimetypes:image/jpeg|max:300',
            'reason' => 'required|in:start,no_face,multi_face,after_tab,camera_back',
            'faces' => 'nullable|integer|min:0|max:20',
        ]);
        $now = $this->svc->now();
        $recent = DB::table('exam_proctor_snapshots')->where('attempt_id', $attempt->id)->where('reason', $data['reason'])
            ->where('created_at', '>', \Illuminate\Support\Carbon::parse($now, 'UTC')->subSeconds($data['reason'] === 'start' ? 3600 * 24 : 50))->exists();
        if ($recent || DB::table('exam_proctor_snapshots')->where('attempt_id', $attempt->id)->count() >= 150) {
            return response()->json(['ok' => true, 'stored' => false]);
        }
        $path = $request->file('photo')->storeAs('proctor/' . $attempt->exam_id . '/' . $attempt->id,
            \Illuminate\Support\Carbon::parse($now)->format('YmdHis') . '-' . $data['reason'] . '-' . \Illuminate\Support\Str::random(6) . '.jpg', 'local');
        DB::table('exam_proctor_snapshots')->insert(['attempt_id' => $attempt->id, 'reason' => $data['reason'], 'faces' => $data['faces'] ?? null, 'path' => $path, 'bytes' => (int) $request->file('photo')->getSize(), 'created_at' => $now]);
        if (in_array($data['reason'], ['no_face', 'multi_face'], true)) {
            $this->svc->event((int) $attempt->id, $data['reason'], $data['reason'] === 'multi_face' ? 'high' : 'med', ['faces' => $data['faces'] ?? null]);
        }

        return response()->json(['ok' => true, 'stored' => true]);
    }

    public function event(Request $request, int $attemptId)
    {
        $attempt = $this->liveAttempt($attemptId);
        $data = $request->validate(['type' => 'required|in:tab_hidden,window_blur,fullscreen_exit,copy_paste,offline,camera_off,camera_denied', 'reason' => 'nullable|string|max:40', 'seconds' => 'nullable|integer|min:0|max:86400']);
        $severity = in_array($data['type'], ['camera_off', 'camera_denied'], true) ? 'high' : (in_array($data['type'], ['tab_hidden', 'fullscreen_exit'], true) ? 'med' : 'low');
        $this->svc->event((int) $attempt->id, $data['type'], $severity, array_filter(['seconds' => $data['seconds'] ?? null, 'reason' => $data['reason'] ?? null], fn ($v) => $v !== null));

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

        $reevals = DB::table('exam_reevaluations')->whereIn('attempt_id', $attempts->pluck('id'))->get()->keyBy('attempt_id');

        return view('studentsupport.online-exam.results', compact('student', 'attempts', 'reevals'));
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
