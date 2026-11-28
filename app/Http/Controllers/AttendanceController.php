<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\AttendanceService;
use App\Support\ExamActor;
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
