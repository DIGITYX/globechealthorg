<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\ExamActor;
use App\Support\ExamMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Doubt clearance.
 *   Students (/doubts): ask a question with an optional photo or PDF, follow the
 *   answer thread, reply, mark it solved or open it again.
 *   Teachers, Academic Admins and the admin (/doubt-desk): the queue, answer,
 *   take a doubt ("assign to me"). The student gets an email for each answer.
 */
class DoubtController extends Controller
{
    public const STATUSES = ['open' => 'Waiting for answer', 'answered' => 'Answered', 'solved' => 'Solved'];
    private const FILE_RULE = 'nullable|file|max:5120|mimes:jpg,jpeg,png,webp,pdf';

    public function __construct(private ExamModeService $students)
    {
    }

    // ================================================================ students

    public function index()
    {
        $student = $this->student();
        if (!$student) {
            session(['student_return' => route('doubts')]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to ask a doubt.');
        }
        $doubts = DB::table('doubts')->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])
            ->orderByRaw("FIELD(status, 'answered', 'open', 'solved')")->orderByDesc('last_activity_at')->get();
        $subjects = $this->subjects($student['course'] ?? null);

        return view('doubts.student.index', compact('student', 'doubts', 'subjects') + ['statuses' => self::STATUSES]);
    }

    public function store(Request $request)
    {
        $student = $this->student();
        abort_unless($student, 403);
        $data = $request->validate([
            'subject' => 'nullable|string|max:150', 'title' => 'required|string|min:5|max:200',
            'body' => 'required|string|min:10|max:5000', 'file' => self::FILE_RULE,
        ], ['title.min' => 'Write a short title (at least 5 letters).', 'body.min' => 'Explain your doubt a little more (at least 10 letters).']);
        $open = DB::table('doubts')->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->where('status', 'open')->count();
        if ($open >= 10) {
            return back()->withInput()->with('failed', 'You already have 10 doubts waiting for an answer. Please wait for them first.');
        }
        $id = DB::transaction(function () use ($student, $data, $request) {
            $id = DB::table('doubts')->insertGetId([
                'student_source' => $student['source'], 'enrollment_no' => $student['enrollment_no'], 'student_name' => $student['name'] ?: null,
                'course_name' => $student['course'] ?? null, 'centre_name' => $student['institute'] ?? null,
                'subject' => $data['subject'] ?? null, 'title' => trim($data['title']), 'status' => 'open',
                'last_activity_at' => now('UTC'), 'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->addMessage($id, 'student', null, $student['name'], $data['body'], $request);

            return $id;
        });

        $msg = ($student['name'] ?: $student['enrollment_no']) . ($student['course'] ?? null ? ' · ' . $student['course'] : '');
        \App\Support\Notify::roles(['teacher', 'academic_admin'], 'New doubt: ' . $data['title'], $msg, route('doubt-desk-show', $id), 'question-circle');
        \App\Support\Notify::admin('New doubt: ' . $data['title'], $msg, route('doubt-desk-show', $id), 'question-circle');

        return redirect()->route('doubt', $id)->with('success', 'Your doubt was sent to the teachers. You will get an email when it is answered.');
    }

    public function show(int $id)
    {
        $student = $this->student();
        abort_unless($student, 403);
        $doubt = $this->ownDoubt($id, $student);
        $messages = DB::table('doubt_messages')->where('doubt_id', $id)->orderBy('id')->get();

        return view('doubts.student.show', compact('student', 'doubt', 'messages') + ['statuses' => self::STATUSES]);
    }

    public function reply(Request $request, int $id)
    {
        $student = $this->student();
        abort_unless($student, 403);
        $doubt = $this->ownDoubt($id, $student);
        $data = $request->validate(['body' => 'required|string|min:2|max:5000', 'file' => self::FILE_RULE]);
        $this->addMessage($id, 'student', null, $student['name'], $data['body'], $request);
        DB::table('doubts')->where('id', $id)->update(['status' => 'open', 'solved_at' => null, 'last_activity_at' => now('UTC'), 'updated_at' => now()]);
        $title = 'Student replied: ' . $doubt->title;
        $doubt->assigned_staff_id
            ? \App\Support\Notify::staff((int) $doubt->assigned_staff_id, $title, $student['name'] ?: $student['enrollment_no'], route('doubt-desk-show', $id), 'chat-left-text')
            : \App\Support\Notify::roles(['teacher', 'academic_admin'], $title, $student['name'] ?: $student['enrollment_no'], route('doubt-desk-show', $id), 'chat-left-text');

        return back()->with('success', $doubt->status === 'solved' ? 'Your doubt is open again. A teacher will answer.' : 'Reply sent.');
    }

    public function solve(int $id)
    {
        $student = $this->student();
        abort_unless($student, 403);
        $this->ownDoubt($id, $student);
        DB::table('doubts')->where('id', $id)->update(['status' => 'solved', 'solved_at' => now('UTC'), 'updated_at' => now()]);

        return back()->with('success', 'Marked as solved. Thank you!');
    }

    // ================================================================ teachers

    public function desk(Request $request)
    {
        $actor = OnlineClassController::actor();
        $status = array_key_exists($request->query('status'), self::STATUSES) || $request->query('status') === 'all' ? $request->query('status') : 'open';
        $mine = $request->boolean('mine');
        $q = trim((string) $request->query('q', ''));
        $course = (string) $request->query('course', '');
        $base = DB::table('doubts as d')->leftJoin('staff_members as s', 's.id', '=', 'd.assigned_staff_id')
            ->when($mine && $actor['type'] === 'staff', fn ($x) => $x->where('d.assigned_staff_id', $actor['id']))
            ->when($course !== '', fn ($x) => $x->where('d.course_name', $course))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('d.title', 'like', "%$q%")->orWhere('d.enrollment_no', 'like', "%$q%")->orWhere('d.student_name', 'like', "%$q%")->orWhere('d.subject', 'like', "%$q%")));
        $counts = (clone $base)->select('d.status', DB::raw('COUNT(*) n'))->groupBy('d.status')->pluck('n', 'status');
        $doubts = (clone $base)->when($status !== 'all', fn ($x) => $x->where('d.status', $status))
            ->select('d.*', 's.name as staff_name')->orderBy($status === 'open' ? 'd.last_activity_at' : 'd.updated_at', $status === 'open' ? 'asc' : 'desc')
            ->paginate(30)->withQueryString();
        $courses = DB::table('doubts')->whereNotNull('course_name')->distinct()->orderBy('course_name')->pluck('course_name');

        return view('doubts.desk.index', compact('actor', 'doubts', 'counts', 'status', 'mine', 'q', 'course', 'courses') + ['statuses' => self::STATUSES]);
    }

    public function deskShow(int $id)
    {
        $actor = OnlineClassController::actor();
        $doubt = DB::table('doubts as d')->leftJoin('staff_members as s', 's.id', '=', 'd.assigned_staff_id')->where('d.id', $id)->select('d.*', 's.name as staff_name')->first();
        abort_unless($doubt, 404);
        $messages = DB::table('doubt_messages')->where('doubt_id', $id)->orderBy('id')->get();
        $others = DB::table('doubts')->where('student_source', $doubt->student_source)->where('enrollment_no', $doubt->enrollment_no)->where('id', '!=', $id)->orderByDesc('id')->limit(5)->get();

        return view('doubts.desk.show', compact('actor', 'doubt', 'messages', 'others') + ['statuses' => self::STATUSES]);
    }

    public function answer(Request $request, int $id)
    {
        $actor = OnlineClassController::actor();
        $doubt = DB::table('doubts')->where('id', $id)->first();
        abort_unless($doubt, 404);
        $data = $request->validate(['body' => 'required|string|min:2|max:8000', 'file' => self::FILE_RULE, 'close' => 'nullable|boolean']);
        $this->addMessage($id, $actor['type'], $actor['id'], $actor['name'], $data['body'], $request);
        $solved = $request->boolean('close');
        DB::table('doubts')->where('id', $id)->update([
            'status' => $solved ? 'solved' : 'answered', 'solved_at' => $solved ? now('UTC') : null,
            'assigned_staff_id' => $doubt->assigned_staff_id ?: ($actor['type'] === 'staff' ? $actor['id'] : null),
            'replies' => DB::raw('replies + 1'), 'last_activity_at' => now('UTC'), 'updated_at' => now(),
        ]);
        ExamActor::audit('doubt.answered', 'doubt:' . $id, ['solved' => $solved]);
        $this->notifyStudent($doubt, $actor['name'], $data['body']);

        return redirect()->route('doubt-desk', ['status' => 'open'])->with('success', 'Answer sent to ' . ($doubt->student_name ?: $doubt->enrollment_no) . '.');
    }

    public function assign(int $id)
    {
        $actor = OnlineClassController::actor();
        abort_unless($actor['type'] === 'staff', 403, 'Only a staff member can take a doubt.');
        DB::table('doubts')->where('id', $id)->update(['assigned_staff_id' => $actor['id'], 'updated_at' => now()]);

        return back()->with('success', 'This doubt is now yours.');
    }

    // ================================================================ shared

    /** Attachment download: the student who owns the doubt, or class staff. */
    public function file(int $messageId)
    {
        $m = DB::table('doubt_messages')->where('id', $messageId)->first();
        abort_unless($m && $m->file_path, 404);
        if (!OnlineClassController::actor()) {
            $student = $this->student();
            abort_unless($student, 403);
            $this->ownDoubt($m->doubt_id, $student);
        }
        abort_unless(Storage::disk('local')->exists($m->file_path), 404);

        return response()->file(Storage::disk('local')->path($m->file_path), [
            'Content-Disposition' => 'inline; filename="' . Str::slug(pathinfo((string) $m->file_name, PATHINFO_FILENAME)) . '.' . pathinfo($m->file_path, PATHINFO_EXTENSION) . '"',
            'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=300',
        ]);
    }

    public static function openCount(): int
    {
        return DB::table('doubts')->where('status', 'open')->count();
    }

    private function addMessage(int $doubtId, string $type, ?int $authorId, ?string $name, string $body, Request $request): void
    {
        $path = $fileName = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('doubts/' . $doubtId, 'local');
            $fileName = Str::limit($request->file('file')->getClientOriginalName(), 180, '');
        }
        DB::table('doubt_messages')->insert([
            'doubt_id' => $doubtId, 'author_type' => $type, 'author_id' => $authorId, 'author_name' => $name ? trim($name) : null,
            'body' => trim($body), 'file_path' => $path, 'file_name' => $fileName, 'created_at' => now('UTC'),
        ]);
    }

    private function notifyStudent(object $doubt, string $teacher, string $body): void
    {
        try {
            $c = $this->students->contact($doubt->student_source, $doubt->enrollment_no) ?? [];
            $email = filter_var(trim((string) ($c['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: null;
            DB::table('exam_mail_outbox')->insertOrIgnore([
                'kind' => 'doubt_answered', 'recipient_type' => 'student', 'student_source' => $doubt->student_source, 'enrollment_no' => $doubt->enrollment_no,
                'to_email' => $email, 'to_name' => trim((string) ($c['name'] ?? '')) ?: $doubt->student_name,
                'subject' => Str::limit('Your doubt was answered: ' . $doubt->title, 250, ''),
                'payload' => json_encode(['title' => $doubt->title, 'teacher' => $teacher, 'excerpt' => Str::limit($body, 400), 'link' => route('doubt', $doubt->id), 'enrollment_no' => $doubt->enrollment_no]),
                'status' => $email ? 'queued' : 'no_email', 'dedupe_key' => 'doubt|' . $doubt->id . '|' . Str::random(12), 'created_at' => now(), 'updated_at' => now(),
            ]);
            if ($email) {
                ExamMailer::kick();
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function ownDoubt(int $id, array $student): object
    {
        $d = DB::table('doubts')->where('id', $id)->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->first();
        abort_unless($d, 404);

        return $d;
    }

    /** Subject suggestions: the student's learning modules and lesson titles. */
    private function subjects(?string $course): array
    {
        if (!$course) {
            return [];
        }

        return DB::table('lms_modules as m')->join('lms_courses as c', 'c.id', '=', 'm.lms_course_id')
            ->where('c.status', 'published')->where('c.course_name', $course)->orderBy('m.title')->distinct()->limit(60)->pluck('m.title')->all();
    }

    private function student(): ?array
    {
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            return null;
        }
        $s = ['source' => (string) session('student_type'), 'enrollment_no' => (string) session('student_enrollment'), 'name' => (string) session('student_name')];
        $profile = $this->students->profile($s['source'], $s['enrollment_no']);

        return $profile ? $s + $profile : null;
    }

    public static function when(?string $utc): string
    {
        return $utc ? Carbon::parse($utc, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') : '';
    }
}
