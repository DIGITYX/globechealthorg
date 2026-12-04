<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\AttendanceService;
use App\Support\ExamActor;
use App\Support\QrAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Classroom attendance register.
 *   Teachers, Academic Admins and the admin: any course, any centre.
 *   Study centres: their own students only.
 * Students see their own figures at /my-attendance.
 */
class AttendanceController extends Controller
{
    private const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    public function __construct(private ExamModeService $students)
    {
    }

    public static function actor(): ?array
    {
        if ($a = OnlineClassController::actor()) {
            return $a + ['institute' => null];
        }
        $c = Auth::guard('center')->user();

        return $c ? ['type' => 'centre', 'id' => (int) $c->getAuthIdentifier(), 'name' => (string) $c->institute_name, 'institute' => (string) $c->institute_name, 'manager' => false, 'teacher' => false] : null;
    }

    public function index(Request $request)
    {
        $actor = self::actor();
        $f = $this->filters($request, $actor);
        $list = DB::table('att_sessions')
            ->when($actor['institute'], fn ($q) => $q->where('institute_name', $actor['institute']))
            ->when($f['course'], fn ($q) => $q->where('course_name', $f['course']))
            ->when($f['institute'] && !$actor['institute'], fn ($q) => $q->where('institute_name', $f['institute']))
            ->orderByDesc('held_on')->orderByDesc('id')->paginate(30)->withQueryString();

        $marked = DB::table('att_marks')->whereIn('att_session_id', collect($list->items())->pluck('id'))->distinct()->pluck('att_session_id')->flip();

        return view('attendance.index', $this->options($actor) + compact('actor', 'list', 'f', 'marked'));
    }

    public function start(Request $request)
    {
        $actor = self::actor();
        $data = $request->validate([
            'course' => 'required|string|max:255', 'session' => 'nullable|string|max:60', 'batch_month' => ['nullable', Rule::in(self::MONTHS)],
            'institute' => 'nullable|string|max:255', 'subject' => 'nullable|string|max:150', 'held_on' => 'required|date|before_or_equal:today|after:2000-01-01',
            'period' => 'nullable|string|max:40', 'topic' => 'nullable|string|max:250',
        ]);
        $institute = $actor['institute'] ?? ($data['institute'] ?? null);
        $roster = $this->students->studentsForCourse($data['course'], $data['session'] ?? null, $data['batch_month'] ?? null, $institute ?: null);
        if (!$roster) {
            return back()->withInput()->with('failed', 'No enrolled students found for this course' . ($institute ? ' at ' . $institute : '') . ' with these filters.');
        }
        $id = DB::table('att_sessions')->insertGetId([
            'course_name' => $data['course'], 'session' => $data['session'] ?? null, 'batch_month' => $data['batch_month'] ?? null, 'institute_name' => $institute ?: null,
            'subject' => $data['subject'] ?? null, 'held_on' => $data['held_on'], 'period' => $data['period'] ?? null, 'topic' => $data['topic'] ?? null,
            'taken_by_type' => $actor['type'], 'taken_by' => $actor['id'], 'taken_by_name' => $actor['name'], 'total' => count($roster),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return redirect()->route('attendance-take', $id);
    }

    public function take(int $id)
    {
        $actor = self::actor();
        $s = $this->find($id, $actor);
        $roster = $this->roster($s);
        $marks = DB::table('att_marks')->where('att_session_id', $id)->get()->keyBy(fn ($m) => $m->student_source . '|' . $m->enrollment_no);

        return view('attendance.take', ['actor' => $actor, 's' => $s, 'roster' => $roster, 'marks' => $marks, 'statuses' => AttendanceService::STATUSES, 'saved' => $marks->isNotEmpty()]);
    }

    public function save(Request $request, int $id)
    {
        $actor = self::actor();
        $s = $this->find($id, $actor);
        // Big classes: the page sends every mark in one JSON field (PHP max_input_vars).
        if ($request->filled('payload')) {
            $p = json_decode((string) $request->input('payload'), true);
            abort_unless(is_array($p), 422, 'Could not read the attendance. Please try again.');
            $request->merge(['mark' => array_map(fn ($v) => is_array($v) ? ($v[0] ?? null) : null, $p), 'note' => array_map(fn ($v) => is_array($v) ? ($v[1] ?? null) : null, $p)]);
        }
        $data = $request->validate(['mark' => 'required|array', 'mark.*' => ['required', Rule::in(array_keys(AttendanceService::STATUSES))], 'note' => 'array', 'note.*' => 'nullable|string|max:190']);
        $roster = collect($this->roster($s))->keyBy(fn ($r) => $r['source'] . '|' . $r['enrollment_no']);
        $rows = [];
        foreach ($data['mark'] as $key => $status) {
            if (!$roster->has($key)) {
                continue;
            }
            [$src, $enr] = explode('|', $key, 2);
            $rows[] = ['att_session_id' => $id, 'student_source' => $src, 'enrollment_no' => $enr, 'student_name' => trim((string) $roster[$key]['name']) ?: null,
                'status' => $status, 'note' => ($data['note'][$key] ?? null) ?: null];
        }
        DB::transaction(function () use ($rows, $id, $roster) {
            DB::table('att_marks')->upsert($rows, ['att_session_id', 'student_source', 'enrollment_no'], ['student_name', 'status', 'note']);
            $present = DB::table('att_marks')->where('att_session_id', $id)->whereIn('status', ['P', 'L'])->count();
            DB::table('att_sessions')->where('id', $id)->update(['present' => $present, 'total' => $roster->count(), 'updated_at' => now()]);
        });
        ExamActor::audit('attendance.saved', 'att:' . $id, ['marked' => count($rows)]);
        $present = collect($rows)->whereIn('status', ['P', 'L'])->count();

        return redirect()->route('attendance', array_filter(['course' => $s->course_name]))->with('success', 'Attendance saved: ' . $present . ' of ' . count($rows) . ' present (' . Carbon::parse($s->held_on)->format('d M Y') . ').');
    }

    public function destroy(int $id)
    {
        $actor = self::actor();
        $s = $this->find($id, $actor);
        abort_unless($actor['type'] === 'admin' || ($actor['type'] === $s->taken_by_type && $actor['id'] === (int) $s->taken_by), 403, 'Only the person who took it, or the admin, can delete it.');
        DB::table('att_sessions')->where('id', $id)->delete();
        ExamActor::audit('attendance.deleted', 'att:' . $id);

        return redirect()->route('attendance')->with('success', 'Attendance for ' . Carbon::parse($s->held_on)->format('d M Y') . ' deleted.');
    }

    public function register(Request $request)
    {
        $actor = self::actor();
        $f = $this->filters($request, $actor);
        $grid = null;
        if ($f['course']) {
            $grid = AttendanceService::register($f['course'], $f['session'], $f['batch'], $f['institute'], $f['from'], $f['to']);
            if ($request->query('export') === 'csv') {
                return $this->csv($grid, $f);
            }
        }

        return view('attendance.register', $this->options($actor) + compact('actor', 'f', 'grid') + ['min' => AttendanceService::MIN_PCT]);
    }

    /** Student: own attendance. */
    public function mine()
    {
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            session(['student_return' => route('my-attendance')]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to see your attendance.');
        }
        $rows = AttendanceService::forStudent((string) session('student_type'), (string) session('student_enrollment'));
        $overall = AttendanceService::summarise($rows);
        $bySubject = $rows->groupBy('subject')->map(fn ($g) => AttendanceService::summarise($g))->sortKeys();

        return view('attendance.mine', ['rows' => $rows->take(80), 'overall' => $overall, 'bySubject' => $bySubject, 'min' => AttendanceService::MIN_PCT, 'statuses' => AttendanceService::STATUSES]);
    }

    // ---------------- QR attendance (teacher side) ----------------

    /** The QR screen for the projector / teacher's phone. */
    public function qr(int $id)
    {
        $actor = self::actor();
        $s = $this->find($id, $actor);

        return view('attendance.qr', ['actor' => $actor, 's' => $s, 'today' => $this->isToday($s), 'open' => $this->qrOpen($s)]);
    }

    /** Open (or extend / close) scanning for this class. */
    public function qrToggle(Request $request, int $id)
    {
        $actor = self::actor();
        $s = $this->find($id, $actor);
        $min = (int) $request->validate(['minutes' => 'required|integer|min:0|max:180'])['minutes'];
        if ($min > 0 && !$this->isToday($s)) {
            return back()->with('failed', 'QR attendance works only on the day of the class (' . Carbon::parse($s->held_on)->format('d M Y') . ').');
        }
        DB::table('att_sessions')->where('id', $id)->update(['qr_until' => $min > 0 ? now()->addMinutes($min) : null, 'updated_at' => now()]);
        ExamActor::audit($min > 0 ? 'attendance.qr_opened' : 'attendance.qr_closed', 'att:' . $id, $min > 0 ? ['minutes' => $min] : []);

        return redirect()->route('attendance-qr', $id)->with('success', $min > 0 ? 'Students can scan the QR for the next ' . $min . ' minutes.' : 'QR scanning closed.');
    }

    /** Polled by the QR screen every few seconds: the current QR and who has scanned. */
    public function qrLive(int $id)
    {
        $actor = self::actor();
        $s = $this->find($id, $actor);
        $open = $this->qrOpen($s);
        $token = $open ? QrAttendance::token($s->id) : null;
        $scans = DB::table('att_marks')->where('att_session_id', $id)->where('via', 'qr')->orderByDesc('scanned_at')
            ->get(['student_name', 'enrollment_no', 'scanned_at', 'note']);

        return response()->json([
            'open' => $open,
            'until' => $open ? Carbon::parse($s->qr_until)->tz('Asia/Kolkata')->format('h:i A') : null,
            'left' => $open ? max(0, now()->diffInSeconds(Carbon::parse($s->qr_until), false)) : 0,
            'token' => $token,
            'img' => $token ? QrAttendance::png(route('attendance-scan', $token)) : null,
            'next' => QrAttendance::STEP - (time() % QrAttendance::STEP),
            'count' => $scans->count(),
            'total' => (int) $s->total,
            'scans' => $scans->take(200)->map(fn ($m) => ['name' => trim((string) $m->student_name) ?: '—', 'enr' => $m->enrollment_no,
                'at' => $m->scanned_at ? Carbon::parse($m->scanned_at)->tz('Asia/Kolkata')->format('h:i:s A') : '', 'flag' => (string) $m->note]),
        ])->header('Cache-Control', 'no-store');
    }

    /** Close scanning; everyone who did not scan (and was not marked by hand) becomes Absent. */
    public function qrFinish(int $id)
    {
        $actor = self::actor();
        $s = $this->find($id, $actor);
        $roster = $this->roster($s);
        $have = DB::table('att_marks')->where('att_session_id', $id)->get(['student_source', 'enrollment_no'])->map(fn ($m) => $m->student_source . '|' . $m->enrollment_no)->flip();
        $rows = [];
        foreach ($roster as $r) {
            if (!isset($have[$r['source'] . '|' . $r['enrollment_no']])) {
                $rows[] = ['att_session_id' => $id, 'student_source' => $r['source'], 'enrollment_no' => $r['enrollment_no'], 'student_name' => trim((string) $r['name']) ?: null, 'status' => 'A'];
            }
        }
        DB::transaction(function () use ($rows, $id, $roster) {
            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table('att_marks')->insertOrIgnore($chunk);
            }
            $present = DB::table('att_marks')->where('att_session_id', $id)->whereIn('status', ['P', 'L'])->count();
            DB::table('att_sessions')->where('id', $id)->update(['qr_until' => null, 'present' => $present, 'total' => count($roster), 'updated_at' => now()]);
        });
        ExamActor::audit('attendance.qr_finished', 'att:' . $id, ['absent' => count($rows)]);

        return redirect()->route('attendance-take', $id)->with('success', 'QR attendance finished: ' . count($rows) . ' student(s) who did not scan are marked Absent. Check the list and change anyone if needed, then press Save.');
    }

    // ---------------- QR attendance (student side) ----------------

    /** The link inside the QR. Remembers the scan, then asks the student to confirm (after signing in if needed). */
    public function scan(Request $request, string $token)
    {
        $sid = QrAttendance::check($token, time());
        if (!$sid) {
            return $this->scanPage('error', 'This QR has expired. QR codes change every 30 seconds — please scan the one on the screen again.');
        }
        session(['att_scan' => ['token' => $token, 'at' => time()]]);
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            session(['student_return' => route('attendance-scan-confirm')]);

            return redirect()->route('Studentlogin')->with('failed', 'Sign in to the student portal to mark your attendance. Do it within 3 minutes of scanning.');
        }

        return redirect()->route('attendance-scan-confirm');
    }

    public function scanConfirm(Request $request)
    {
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            session(['student_return' => route('attendance-scan-confirm')]);

            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to mark your attendance.');
        }
        [$s, $error] = $this->pendingScan();
        if ($error) {
            return $this->scanPage('error', $error);
        }
        $mark = DB::table('att_marks')->where('att_session_id', $s->id)->where('student_source', session('student_type'))->where('enrollment_no', session('student_enrollment'))->first();
        if ($mark) {
            session()->forget('att_scan');

            return $this->scanPage('done', 'Your attendance for this class is already recorded (' . (AttendanceService::STATUSES[$mark->status] ?? $mark->status) . ').', $s);
        }
        if ($request->isMethod('get')) {
            return $this->scanPage('confirm', null, $s);
        }

        // POST: record it.
        $device = $this->deviceId($request);
        $other = DB::table('att_marks')->where('att_session_id', $s->id)->where('device', $device)->where('enrollment_no', '!=', session('student_enrollment'))->value('enrollment_no');
        $ok = DB::table('att_marks')->insertOrIgnore([
            'att_session_id' => $s->id, 'student_source' => session('student_type'), 'enrollment_no' => session('student_enrollment'),
            'student_name' => trim((string) session('student_name')) ?: null, 'status' => 'P', 'via' => 'qr', 'scanned_at' => now(), 'device' => $device,
            'note' => $other ? 'Same phone as ' . mb_substr($other, 0, 60) : null,
        ]);
        session()->forget('att_scan');
        if ($ok) {
            $present = DB::table('att_marks')->where('att_session_id', $s->id)->whereIn('status', ['P', 'L'])->count();
            DB::table('att_sessions')->where('id', $s->id)->update(['present' => $present, 'updated_at' => now()]);
        }

        return $this->scanPage('done', 'Your attendance is marked: Present.', $s)->withCookie(cookie()->forever('att_dev', $request->cookie('att_dev') ?: $device . bin2hex(random_bytes(8)), null, null, null, true, false, 'lax'));
    }

    // ------------------------------------------------------------------

    private function csv(array $grid, array $f)
    {
        $name = 'attendance-' . \Illuminate\Support\Str::slug($f['course']) . '-' . $f['from']->format('Ymd') . '-' . $f['to']->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($grid) {
            $out = fopen('php://output', 'w');
            $head = ['Enrollment no', 'Name', 'Centre'];
            foreach ($grid['sessions'] as $s) {
                $head[] = Carbon::parse($s->held_on)->format('d-m-Y') . ($s->subject ? ' ' . $s->subject : '');
            }
            fputcsv($out, array_merge($head, ['Online classes attended', 'Present', 'Held', '%']));
            foreach ($grid['students'] as $st) {
                $row = [$st['enrollment_no'], trim((string) $st['name']), $st['institute']];
                foreach ($grid['sessions'] as $s) {
                    $row[] = $st['cells'][$s->id] ?? '';
                }
                $classroom = collect($st['cells'])->filter(fn ($v) => in_array($v, ['P', 'L'], true))->count();
                fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v, array_merge($row, [$st['present'] - $classroom, $st['present'], $st['held'], $st['pct']])));
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filters(Request $request, array $actor): array
    {
        $to = $request->date('to') ?? Carbon::today('Asia/Kolkata');
        $from = $request->date('from') ?? $to->copy()->startOfMonth();
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }
        if ($from->diffInDays($to) > 400) {
            $from = $to->copy()->subDays(400);
        }

        return [
            'course' => (string) $request->query('course', ''), 'session' => (string) $request->query('session', ''),
            'batch' => in_array($request->query('batch'), self::MONTHS, true) ? $request->query('batch') : '',
            'institute' => $actor['institute'] ?? (string) $request->query('institute', ''), 'from' => $from, 'to' => $to,
        ];
    }

    private function options(array $actor): array
    {
        return [
            'courses' => DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')->unique()->values(),
            'sessions' => DB::table('academic_sessions')->orderByDesc('session_name')->pluck('session_name'),
            'institutes' => $actor['institute'] ? collect([$actor['institute']]) : DB::table('add_institute')->orderBy('institute_name')->pluck('institute_name'),
            'months' => self::MONTHS,
        ];
    }

    private function isToday(object $s): bool
    {
        return Carbon::parse($s->held_on)->toDateString() === Carbon::today('Asia/Kolkata')->toDateString();
    }

    private function qrOpen(object $s): bool
    {
        return $s->qr_until && Carbon::parse($s->qr_until)->isFuture() && $this->isToday($s);
    }

    /** [class, error] for the QR the student scanned (kept in the session while they sign in). */
    private function pendingScan(): array
    {
        $scan = session('att_scan');
        if (!is_array($scan) || empty($scan['token']) || empty($scan['at'])) {
            return [null, 'Scan the QR shown in your class to mark attendance.'];
        }
        if (time() - (int) $scan['at'] > QrAttendance::CLAIM_SECONDS) {
            session()->forget('att_scan');

            return [null, 'More than 3 minutes passed since you scanned. Please scan the QR on the screen again.'];
        }
        $sid = QrAttendance::check((string) $scan['token'], (int) $scan['at']);
        $s = $sid ? DB::table('att_sessions')->where('id', $sid)->first() : null;
        if (!$s) {
            return [null, 'This QR is not valid. Please scan the QR on the screen again.'];
        }
        if (!$s->qr_until || Carbon::parse($s->qr_until)->timestamp < (int) $scan['at'] || !$this->isToday($s)) {
            return [null, 'QR attendance for this class is closed. Please speak to your teacher.'];
        }
        if (!QrAttendance::inRoster($s, session('student_type') . '|' . session('student_enrollment'))) {
            return [null, 'This class is not for your course / batch / centre, so your attendance cannot be marked here.'];
        }

        return [$s, null];
    }

    private function scanPage(string $state, ?string $message, ?object $s = null)
    {
        return response()->view('attendance.scan', ['state' => $state, 'message' => $message, 's' => $s])->header('Cache-Control', 'no-store');
    }

    /** First 16 hex of the phone's attendance cookie (set on the first scan). */
    private function deviceId(Request $request): string
    {
        $c = (string) $request->cookie('att_dev');

        return preg_match('/^[a-f0-9]{16}/', $c) ? substr($c, 0, 16) : bin2hex(random_bytes(8));
    }

    private function roster(object $s): array
    {
        return $this->students->studentsForCourse($s->course_name, $s->session ?: null, $s->batch_month ?: null, $s->institute_name ?: null);
    }

    private function find(int $id, array $actor): object
    {
        $s = DB::table('att_sessions')->where('id', $id)->first();
        abort_unless($s, 404);
        abort_if($actor['institute'] && $s->institute_name !== $actor['institute'], 403);

        return $s;
    }
}
