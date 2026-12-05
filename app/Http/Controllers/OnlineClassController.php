<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\ExamActor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Online Class (Google Meet) for staff.
 *  - Managers (admin, Academic Admin) schedule classes for a course, assign
 *    the teacher and can repeat a class weekly.
 *  - A teacher sees only their own classes: roster, attendance, materials and
 *    the class's Meet link.
 * Meet links are entered by hand (MANUAL LINK); no Google API is connected.
 */
class OnlineClassController extends Controller
{
    public const TZ = 'Asia/Kolkata';
    public const MEET_PATTERN = '#^https://(meet\.google\.com/[a-z]{3,4}-[a-z]{4}-[a-z]{3,4}([/?].*)?|meet\.jit\.si/[A-Za-z0-9_-]{8,80}|meet\.globechealth\.ac\.in/[A-Za-z0-9_-]{8,80})$#i';
    public const LINK_HELP = 'Use a Google Meet link (https://meet.google.com/abc-defg-hij) or a Jitsi link (https://meet.jit.si/…), or leave it empty for a free Jitsi room.';

    /** A free, private Jitsi Meet room (no account or API key needed; no time limit). */
    public static function jitsiLink(): string
    {
        // Our own Jitsi server when it is set up (only people with a pass from this site can enter), else the public one.
        return \App\Support\OwnJitsi::enabled() ? \App\Support\OwnJitsi::newRoomUrl() : ('https://meet.jit.si/' . org_short('GAHSC') . '-') . Str::random(24);
    }

    public static function linkKind(?string $url): ?string
    {
        return !$url ? null : (str_contains($url, 'meet.jit.si') || \App\Support\OwnJitsi::isOwn($url) ? 'jitsi' : 'meet');
    }

    /** Where a student goes to join: own Jitsi gets a member pass, public Jitsi gets the name filled in. */
    public static function studentUrl(object $class, string $name): string
    {
        $url = $class->meet_url;
        if (\App\Support\OwnJitsi::isOwn($url)) {
            $until = \Illuminate\Support\Carbon::parse($class->starts_at, 'UTC')->addMinutes($class->duration_min + 30);

            return \App\Support\OwnJitsi::joinUrl($url, $name, false, $until);
        }
        if (str_contains($url, 'meet.jit.si')) {
            $url .= '#userInfo.displayName=' . rawurlencode('"' . $name . '"');
        }

        return $url;
    }

    /** Teacher / manager starts the class: own Jitsi gets a moderator pass. */
    public function start(int $id)
    {
        $actor = self::actor();
        $class = $this->allowed($actor, $id);
        abort_unless($class->meet_url, 404);
        if (!\App\Support\OwnJitsi::isOwn($class->meet_url)) {
            return redirect()->away($class->meet_url);
        }
        $until = \Illuminate\Support\Carbon::parse($class->starts_at, 'UTC')->addMinutes($class->duration_min + 60);
        if ($until->lt(now('UTC')->addHour())) {
            $until = now('UTC')->addHours(2);
        }

        return redirect()->away(\App\Support\OwnJitsi::joinUrl($class->meet_url, $actor['name'] . ' (Teacher)', true, $until, $actor['type'] . ':' . $actor['id']));
    }

    public function __construct(private ExamModeService $students)
    {
    }

    /** ['type','id','name','manager'(bool),'teacher'(bool)] or null. */
    public static function actor(): ?array
    {
        $staff = Auth::guard('staff')->user();
        if ($staff && $staff->is_active && in_array($staff->role, ['academic_admin', 'teacher'], true)) {
            return ['type' => 'staff', 'id' => (int) $staff->id, 'name' => $staff->name, 'manager' => $staff->role === 'academic_admin', 'teacher' => $staff->role === 'teacher'];
        }
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            return ['type' => 'admin', 'id' => (int) $admin->getAuthIdentifier(), 'name' => 'Admin', 'manager' => true, 'teacher' => false];
        }

        return null;
    }

    public function index(Request $request)
    {
        $actor = self::actor();
        $when = $request->query('when', 'upcoming');
        $q = DB::table('online_classes as c')->leftJoin('staff_members as s', 's.id', '=', 'c.teacher_id')->select('c.*', 's.name as teacher_name');
        if (!$actor['manager']) {
            $q->where('c.teacher_id', $actor['id']);
        }
        $now = now('UTC');
        $when === 'past'
            ? $q->where('c.starts_at', '<', $now->copy()->subHours(6))->orderByDesc('c.starts_at')
            : $q->where('c.starts_at', '>=', $now->copy()->subHours(6))->orderBy('c.starts_at');
        $classes = $q->paginate(30)->withQueryString();

        return view('online-class.manage.index', ['actor' => $actor, 'classes' => $classes, 'when' => $when, 'tz' => self::TZ]);
    }

    public function create()
    {
        abort_unless(self::actor()['manager'], 403);

        return $this->form(null);
    }

    public function edit(int $id)
    {
        abort_unless(self::actor()['manager'], 403);

        return $this->form($this->find($id));
    }

    public function store(Request $request)
    {
        $actor = self::actor();
        abort_unless($actor['manager'], 403);
        $data = $this->validated($request, true);
        $repeat = (int) ($data['repeat_weeks'] ?? 1);
        $series = $repeat > 1 ? Str::random(20) : null;
        $start = Carbon::parse($data['starts_local'], self::TZ)->utc();
        $firstId = null;
        $ids = [];
        for ($i = 0; $i < $repeat; $i++) {
            $row = $this->row($data);
            $auto = !$row['meet_url'];
            if ($auto) {
                $row['meet_url'] = self::jitsiLink();   // each class gets its own room
            }
            $id = DB::table('online_classes')->insertGetId($row + [
                'starts_at' => $start->copy()->addWeeks($i), 'series_key' => $series, 'status' => 'scheduled', 'link_source' => $auto ? 'jitsi' : 'manual',
                'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
            ]);
            $firstId ??= $id;
            $ids[] = $id;
        }
        ExamActor::audit('class.scheduled', 'class:' . $firstId, ['count' => $repeat]);
        $mails = \App\Support\ClassMailer::scheduled($ids);

        return redirect()->route('class-manage')->with('success', ($repeat > 1 ? "$repeat weekly classes scheduled." : 'Class scheduled.') . " $mails student email(s) are being sent.");
    }

    public function update(Request $request, int $id)
    {
        abort_unless(self::actor()['manager'], 403);
        $before = $this->find($id);
        $data = $this->validated($request, false);
        $row = $this->row($data);
        if (!$row['meet_url']) {
            // Blank keeps a Jitsi room the class already has, else makes one.
            $row['meet_url'] = $before->link_source === 'jitsi' && $before->meet_url ? $before->meet_url : self::jitsiLink();
            $row['link_source'] = 'jitsi';
        } elseif ($row['meet_url'] !== $before->meet_url) {
            $row['link_source'] = 'manual';
        }
        DB::table('online_classes')->where('id', $id)->update($row + ['starts_at' => Carbon::parse($data['starts_local'], self::TZ)->utc(), 'updated_at' => now()]);
        ExamActor::audit('class.updated', 'class:' . $id);
        $after = $this->find($id);
        $note = '';
        if ($before->status === 'scheduled' && Carbon::parse($before->starts_at, 'UTC')->ne(Carbon::parse($after->starts_at, 'UTC'))) {
            $note = ' ' . \App\Support\ClassMailer::changed($after, $before->starts_at) . ' student(s) are being emailed the new time.';
        }

        return redirect()->route('class-show', $id)->with('success', 'Class updated.' . $note);
    }

    public function cancel(Request $request, int $id)
    {
        abort_unless(self::actor()['manager'], 403);
        $data = $request->validate(['reason' => 'required|string|min:3|max:255']);
        $class = $this->find($id);
        DB::table('online_classes')->where('id', $id)->update(['status' => 'cancelled', 'cancel_reason' => $data['reason'], 'updated_at' => now()]);
        ExamActor::audit('class.cancelled', 'class:' . $id, $data);
        $mails = $class->status === 'scheduled' ? \App\Support\ClassMailer::cancelled($class, $data['reason']) : 0;

        return back()->with('success', "Class cancelled. Students see it as cancelled; $mails email(s) are being sent.");
    }

    /** Roster, attendance, materials and the Meet link of one class. */
    public function show(int $id)
    {
        $actor = self::actor();
        $class = $this->allowed($actor, $id);
        $roster = $this->students->studentsForCourse($class->course_name, $class->session, $class->batch_month, $class->institute_name);
        $att = DB::table('online_class_attendance')->where('class_id', $id)->get()->keyBy(fn ($a) => $a->student_source . '|' . $a->enrollment_no);
        $materials = DB::table('online_class_materials')->where('class_id', $id)->orderBy('id')->get();
        $teacher = $class->teacher_id ? DB::table('staff_members')->where('id', $class->teacher_id)->value('name') : null;

        return view('online-class.manage.show', ['actor' => $actor, 'class' => $class, 'roster' => $roster, 'att' => $att, 'materials' => $materials, 'teacher' => $teacher, 'tz' => self::TZ]);
    }

    public function updateLink(Request $request, int $id)
    {
        $actor = self::actor();
        $this->allowed($actor, $id);
        if ($request->input('use') === 'jitsi') {
            DB::table('online_classes')->where('id', $id)->update(['meet_url' => self::jitsiLink(), 'link_source' => 'jitsi', 'updated_at' => now()]);
            ExamActor::audit('class.link_updated', 'class:' . $id, ['kind' => 'jitsi']);

            return back()->with('success', \App\Support\OwnJitsi::enabled() ? 'A new room on our own video server was made for this class.' : 'A new free Jitsi room was made for this class.');
        }
        $data = $request->validate(['meet_url' => ['required', 'url', 'max:255', 'regex:' . self::MEET_PATTERN]], ['meet_url.regex' => self::LINK_HELP]);
        DB::table('online_classes')->where('id', $id)->update(['meet_url' => $data['meet_url'], 'link_source' => self::linkKind($data['meet_url']) === 'jitsi' ? 'jitsi' : 'manual', 'updated_at' => now()]);
        ExamActor::audit('class.link_updated', 'class:' . $id);

        return back()->with('success', 'Meet link saved.');
    }

    public function markAttendance(Request $request, int $id)
    {
        $actor = self::actor();
        $class = $this->allowed($actor, $id);
        abort_if(Carbon::parse($class->starts_at, 'UTC')->isFuture(), 409, 'Attendance can be marked once the class has started.');
        $data = $request->validate([
            'marks' => 'required|array',
            'marks.*' => 'nullable|in:present,absent',
            'note' => 'nullable|array',
            'note.*' => 'nullable|string|max:255',
        ]);
        $roster = collect($this->students->studentsForCourse($class->course_name, $class->session, $class->batch_month, $class->institute_name))
            ->keyBy(fn ($s) => $s['source'] . '|' . $s['enrollment_no']);
        $changed = 0;
        foreach ($data['marks'] as $key => $status) {
            if (!$status || !$roster->has($key)) {
                continue;
            }
            [$source, $enr] = explode('|', $key, 2);
            $row = DB::table('online_class_attendance')->where('class_id', $id)->where('student_source', $source)->where('enrollment_no', $enr)->first();
            $note = $data['note'][$key] ?? null;
            if ($row && $row->status === $status && $row->note === $note) {
                continue;
            }
            DB::table('online_class_attendance')->updateOrInsert(
                ['class_id' => $id, 'student_source' => $source, 'enrollment_no' => $enr],
                ['student_name' => $roster[$key]['name'], 'status' => $status, 'note' => $note, 'marked_by_type' => $actor['type'], 'marked_by' => $actor['id'], 'updated_at' => now(), 'created_at' => $row->created_at ?? now()]
            );
            $changed++;
        }
        ExamActor::audit('class.attendance_marked', 'class:' . $id, ['changed' => $changed]);

        return back()->with('success', "Attendance saved ($changed change(s)).");
    }

    public function addMaterial(Request $request, int $id)
    {
        $actor = self::actor();
        $this->allowed($actor, $id);
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'url' => 'nullable|url|max:500|required_without:file',
            'file' => 'nullable|file|max:10240|mimes:pdf,ppt,pptx,doc,docx,jpg,jpeg,png|required_without:url',
        ], ['url.required_without' => 'Add a link or upload a file.', 'file.required_without' => 'Add a link or upload a file.']);
        $path = $request->hasFile('file') ? $request->file('file')->store('class-materials/' . $id, 'local') : null;
        DB::table('online_class_materials')->insert(['class_id' => $id, 'title' => $data['title'], 'file_path' => $path, 'url' => $path ? null : ($data['url'] ?? null),
            'added_by_type' => $actor['type'], 'added_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now()]);
        ExamActor::audit('class.material_added', 'class:' . $id, ['title' => $data['title']]);

        return back()->with('success', 'Material added. Students of this class can open it.');
    }

    public function deleteMaterial(int $id, int $materialId)
    {
        $this->allowed(self::actor(), $id);
        $m = DB::table('online_class_materials')->where('class_id', $id)->where('id', $materialId)->first();
        abort_unless($m, 404);
        if ($m->file_path) {
            Storage::disk('local')->delete($m->file_path);
        }
        DB::table('online_class_materials')->where('id', $materialId)->delete();
        ExamActor::audit('class.material_removed', 'class:' . $id, ['material' => $materialId]);

        return back()->with('success', 'Material removed.');
    }

    public function downloadMaterial(int $id, int $materialId)
    {
        $this->allowed(self::actor(), $id);

        return self::streamMaterial($id, $materialId);
    }

    public static function streamMaterial(int $classId, int $materialId)
    {
        $m = DB::table('online_class_materials')->where('class_id', $classId)->where('id', $materialId)->first();
        abort_unless($m && $m->file_path && Storage::disk('local')->exists($m->file_path), 404);
        $ext = pathinfo($m->file_path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download($m->file_path, Str::slug($m->title) . '.' . $ext, ['X-Content-Type-Options' => 'nosniff']);
    }

    // ---------------------------------------------------------------------

    private function form(?object $class)
    {
        return view('online-class.manage.form', [
            'actor' => self::actor(),
            'class' => $class,
            'courses' => DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')->unique()->values(),
            'sessions' => DB::table('academic_sessions')->orderByDesc('session_name')->pluck('session_name'),
            'institutes' => DB::table('add_institute')->orderBy('institute_name')->pluck('institute_name'),
            'teachers' => DB::table('staff_members')->where('is_active', true)->where('role', 'teacher')->orderBy('name')->get(['id', 'name', 'institute_name']),
            'tz' => self::TZ,
        ]);
    }

    private function validated(Request $request, bool $creating): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'nullable|string|max:120',
            'course_name' => 'required|string|max:255|exists:create_courses,academic_course_name',
            'session' => 'nullable|string|max:255',
            'batch_month' => 'nullable|string|max:30',
            'institute_name' => 'nullable|string|max:255',
            'teacher_id' => 'nullable|integer|exists:staff_members,id',
            'starts_local' => 'required|date' . ($creating ? '|after:now' : ''),
            'duration_min' => 'required|integer|min:10|max:480',
            'meet_url' => ['nullable', 'url', 'max:255', 'regex:' . self::MEET_PATTERN],
            'description' => 'nullable|string|max:3000',
            'repeat_weeks' => 'nullable|integer|min:1|max:26',
        ], ['meet_url.regex' => self::LINK_HELP, 'starts_local.after' => 'Choose a start time in the future.']);
    }

    private function row(array $d): array
    {
        return [
            'title' => $d['title'], 'subject' => $d['subject'] ?: null, 'course_name' => $d['course_name'],
            'session' => $d['session'] ?: null, 'batch_month' => $d['batch_month'] ?: null, 'institute_name' => $d['institute_name'] ?: null,
            'teacher_id' => $d['teacher_id'] ?: null, 'duration_min' => $d['duration_min'], 'meet_url' => $d['meet_url'] ?: null,
            'description' => $d['description'] ?: null,
        ];
    }

    private function find(int $id): object
    {
        $c = DB::table('online_classes')->where('id', $id)->first();
        abort_unless($c, 404);

        return $c;
    }

    /** Managers see every class; a teacher only their own. */
    private function allowed(?array $actor, int $id): object
    {
        $class = $this->find($id);
        abort_unless($actor && ($actor['manager'] || (int) $class->teacher_id === $actor['id']), 403, 'This class is not assigned to you.');

        return $class;
    }
}
