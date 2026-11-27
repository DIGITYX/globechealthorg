<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\ExamActor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Live invigilation for online exams (admin, Exam Controller, Invigilator).
 *
 * Shows who is writing, camera state, face count and signals (tab left,
 * no face, more than one face, camera off). Invigilators can warn a student
 * on screen and write notes; the admin or an Exam Controller records the
 * review outcome. Nothing here submits, fails or changes marks.
 *
 * An Invigilator whose staff record names a centre sees only that centre's
 * students.
 */
class InvigilationController extends Controller
{
    private const TZ = 'Asia/Kolkata';
    public const SIGNALS = ['tab_hidden' => 'Left tab', 'no_face' => 'No face', 'multi_face' => 'More than one face', 'camera_off' => 'Camera off', 'camera_denied' => 'Camera not allowed', 'offline' => 'Went offline'];
    public const RETENTION_DAYS = 30;

    public function __construct(private ExamModeService $modes)
    {
    }

    /** Exams that are live now, starting today, or recently finished. */
    public function index()
    {
        $now = Carbon::now('UTC');
        $exams = DB::table('exam_exams')->where('status', 'published')
            ->where('end_at', '>=', $now->copy()->subDays(14))->where('start_at', '<=', $now->copy()->addDays(1))
            ->orderBy('start_at')->get();
        $counts = DB::table('exam_attempts')->whereIn('exam_id', $exams->pluck('id'))
            ->select('exam_id', DB::raw("SUM(status='in_progress') live"), DB::raw('COUNT(*) total'))->groupBy('exam_id')->get()->keyBy('exam_id');

        return view('exam.invigilate.index', ['actor' => ExamActor::invigilator(), 'exams' => $exams, 'counts' => $counts, 'tz' => self::TZ, 'now' => $now]);
    }

    public function exam(int $examId)
    {
        $exam = $this->findExam($examId);

        return view('exam.invigilate.exam', ['actor' => ExamActor::invigilator(), 'exam' => $exam, 'tz' => self::TZ, 'signals' => self::SIGNALS]);
    }

    /** JSON for the live table (refreshed every 15 seconds). */
    public function live(int $examId)
    {
        $exam = $this->findExam($examId);
        $attempts = $this->attemptsFor($exam);
        $ids = $attempts->pluck('id');
        $events = DB::table('exam_proctor_events')->whereIn('attempt_id', $ids)->whereIn('type', array_keys(self::SIGNALS))
            ->select('attempt_id', 'type', DB::raw('COUNT(*) n'))->groupBy('attempt_id', 'type')->get()->groupBy('attempt_id');
        $snaps = DB::table('exam_proctor_snapshots')->whereIn('attempt_id', $ids)->select('attempt_id', DB::raw('MAX(id) last'), DB::raw('COUNT(*) n'))->groupBy('attempt_id')->get()->keyBy('attempt_id');
        $warned = DB::table('exam_proctor_notes')->whereIn('attempt_id', $ids)->where('kind', 'warning')->select('attempt_id', DB::raw('COUNT(*) n'))->groupBy('attempt_id')->pluck('n', 'attempt_id');
        $now = Carbon::now('UTC');

        $rows = $attempts->map(function ($a) use ($events, $snaps, $warned, $now, $examId) {
            $sig = [];
            foreach ($events[$a->id] ?? [] as $e) {
                $sig[$e->type] = (int) $e->n;
            }
            $seen = $a->last_seen_at ? (int) Carbon::parse($a->last_seen_at, 'UTC')->diffInSeconds($now, true) : null;

            return [
                'id' => $a->id, 'name' => $a->student_name, 'enrollment_no' => $a->enrollment_no, 'status' => $a->status,
                'online' => $a->status === 'in_progress' && $seen !== null && $seen <= 75,
                'seen_s' => $seen, 'cam' => $a->cam_state, 'faces' => $a->last_faces,
                'signals' => $sig, 'flags' => array_sum($sig), 'warnings' => (int) ($warned[$a->id] ?? 0),
                'photos' => (int) ($snaps[$a->id]->n ?? 0),
                'photo_url' => isset($snaps[$a->id]) ? route('invigilate-photo', [$examId, $snaps[$a->id]->last]) : null,
                'review' => $a->review_status,
                'url' => route('invigilate-attempt', [$examId, $a->id]),
            ];
        })->sortByDesc(fn ($r) => [$r['status'] === 'in_progress' ? 1 : 0, $r['flags']])->values();

        return response()->json([
            'server_time' => $now->copy()->tz(self::TZ)->format('h:i:s A'),
            'writing' => $rows->where('status', 'in_progress')->count(),
            'finished' => $rows->where('status', '!=', 'in_progress')->count(),
            'flagged' => $rows->where('flags', '>', 0)->count(),
            'rows' => $rows,
        ]);
    }

    /** One student's timeline: signals, photos, warnings and notes. */
    public function attempt(int $examId, int $attemptId)
    {
        $exam = $this->findExam($examId);
        $a = $this->findAttempt($exam, $attemptId);
        // no_face / multi_face events are written together with their photo: the photo row shows them.
        $events = DB::table('exam_proctor_events')->where('attempt_id', $a->id)->whereNotIn('type', ['no_face', 'multi_face'])->orderBy('id')->get();
        $snaps = DB::table('exam_proctor_snapshots')->where('attempt_id', $a->id)->orderBy('id')->get();
        $notes = DB::table('exam_proctor_notes')->where('attempt_id', $a->id)->orderBy('id')->get();

        $timeline = collect()
            ->concat($events->map(fn ($e) => ['at' => $e->created_at, 'kind' => 'event', 'type' => $e->type, 'severity' => $e->severity, 'meta' => $e->meta ? json_decode($e->meta, true) : []]))
            ->concat($snaps->map(fn ($s) => ['at' => $s->created_at, 'kind' => 'photo', 'reason' => $s->reason, 'faces' => $s->faces, 'id' => $s->id]))
            ->concat($notes->map(fn ($n) => ['at' => $n->created_at, 'kind' => $n->kind, 'body' => $n->body, 'by' => ExamActor::label($n->author_type, $n->author_id), 'seen_at' => $n->seen_at]))
            ->sortBy('at')->values();

        return view('exam.invigilate.attempt', [
            'actor' => ExamActor::invigilator(), 'exam' => $exam, 'a' => $a, 'timeline' => $timeline, 'tz' => self::TZ, 'signals' => self::SIGNALS,
            'photosGone' => $exam->result_released_at && Carbon::parse($exam->result_released_at, 'UTC')->addDays(self::RETENTION_DAYS)->isPast(),
            'reviewer' => $a->reviewed_by_type ? ExamActor::label($a->reviewed_by_type, $a->reviewed_by) : null,
        ]);
    }

    /** Stream one photo (private disk; never a public URL). */
    public function photo(int $examId, int $snapId)
    {
        $exam = $this->findExam($examId);
        $s = DB::table('exam_proctor_snapshots')->where('id', $snapId)->first();
        abort_unless($s, 404);
        $this->findAttempt($exam, (int) $s->attempt_id);
        abort_unless(Storage::disk('local')->exists($s->path), 404);

        return response()->file(Storage::disk('local')->path($s->path), [
            'Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, max-age=600', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Show a warning on the student's exam screen (only while they are writing). */
    public function warn(Request $request, int $examId, int $attemptId)
    {
        $exam = $this->findExam($examId);
        $a = $this->findAttempt($exam, $attemptId);
        $data = $request->validate(['message' => 'required|string|min:3|max:300']);
        if ($a->status !== 'in_progress') {
            return back()->with('failed', 'The student has already finished, so a warning cannot be shown. Add a note instead.');
        }
        $this->addNote($a->id, 'warning', $data['message']);

        return back()->with('success', 'Warning sent. It appears on the student\'s screen within about 30 seconds.');
    }

    public function note(Request $request, int $examId, int $attemptId)
    {
        $exam = $this->findExam($examId);
        $a = $this->findAttempt($exam, $attemptId);
        $data = $request->validate(['note' => 'required|string|min:3|max:500']);
        $this->addNote($a->id, 'note', $data['note']);

        return back()->with('success', 'Note saved.');
    }

    /** Review outcome (admin or Exam Controller). Recorded only; marks are not changed here. */
    public function review(Request $request, int $examId, int $attemptId)
    {
        $actor = ExamActor::invigilator();
        abort_unless($actor['manager'], 403);
        $exam = $this->findExam($examId);
        $a = $this->findAttempt($exam, $attemptId);
        abort_if($a->status === 'in_progress', 409, 'Review after the student finishes.');
        $data = $request->validate(['review_status' => 'required|in:cleared,concern', 'review_note' => 'required_if:review_status,concern|nullable|string|max:1000']);
        DB::table('exam_attempts')->where('id', $a->id)->update([
            'review_status' => $data['review_status'], 'review_note' => $data['review_note'] ?? null,
            'reviewed_by_type' => $actor['type'], 'reviewed_by' => $actor['id'], 'reviewed_at' => now('UTC'), 'updated_at' => now(),
        ]);
        ExamActor::audit('exam.proctor_review', 'attempt:' . $a->id, ['status' => $data['review_status']]);

        return back()->with('success', $data['review_status'] === 'cleared' ? 'Marked as cleared.' : 'Concern recorded for the exam office.');
    }

    /**
     * Delete photos 30 days after an exam's results are released (or after a
     * cancelled exam was last changed). Run daily by the scheduler.
     */
    public static function purgeOldPhotos(): int
    {
        $cut = Carbon::now('UTC')->subDays(self::RETENTION_DAYS);
        $examIds = DB::table('exam_exams')
            ->where(fn ($w) => $w->where(fn ($x) => $x->whereNotNull('result_released_at')->where('result_released_at', '<', $cut))
                ->orWhere(fn ($x) => $x->where('status', 'cancelled')->where('updated_at', '<', $cut)))
            ->pluck('id');
        $n = 0;
        DB::table('exam_proctor_snapshots as s')->join('exam_attempts as a', 'a.id', '=', 's.attempt_id')->whereIn('a.exam_id', $examIds)
            ->select('s.id', 's.path')->orderBy('s.id')->chunk(500, function ($rows) use (&$n) {
                foreach ($rows as $r) {
                    Storage::disk('local')->delete($r->path);
                }
                $n += DB::table('exam_proctor_snapshots')->whereIn('id', $rows->pluck('id'))->delete();
            });

        return $n;
    }

    // ---------------------------------------------------------------------

    private function addNote(int $attemptId, string $kind, string $body): void
    {
        $actor = ExamActor::invigilator();
        DB::table('exam_proctor_notes')->insert(['attempt_id' => $attemptId, 'kind' => $kind, 'body' => $body, 'author_type' => $actor['type'], 'author_id' => $actor['id'], 'created_at' => now('UTC')]);
        ExamActor::audit('exam.proctor_' . $kind, 'attempt:' . $attemptId);
    }

    private function findExam(int $id): object
    {
        $exam = DB::table('exam_exams')->where('id', $id)->first();
        abort_unless($exam, 404);

        return $exam;
    }

    /** Attempts of the exam this person may see (an Invigilator with a centre: only that centre). */
    private function attemptsFor(object $exam)
    {
        $attempts = DB::table('exam_attempts')->where('exam_id', $exam->id)->orderBy('enrollment_no')->get();
        $scope = ExamActor::invigilator()['institute'] ?? null;
        if (!$scope) {
            return $attempts;
        }

        return $attempts->filter(fn ($a) => strcasecmp(trim((string) ($this->modes->profile($a->student_source, $a->enrollment_no)['institute'] ?? '')), trim($scope)) === 0)->values();
    }

    private function findAttempt(object $exam, int $attemptId): object
    {
        $a = $this->attemptsFor($exam)->firstWhere('id', $attemptId);
        abort_unless($a, 404);

        return $a;
    }
}
