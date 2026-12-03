<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Student side of Online Class (header button "Online Class").
 * A student sees classes of their own course (and session / batch / centre
 * when the class is limited to them). The Meet link is never shown: Join
 * goes through the server, which checks the student and the time (from 15
 * minutes before the start to the end) and records the join.
 */
class StudentClassController extends Controller
{
    public const JOIN_EARLY_MIN = 15;

    public function __construct(private ExamModeService $students)
    {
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

    public function index()
    {
        \App\Support\ExamMailer::tick();
        $student = $this->student();
        if (!$student) {
            session(['student_return' => route('online-class')]);
            return view('online-class.student.index', ['student' => null, 'today' => collect(), 'upcoming' => collect(), 'past' => collect()]);
        }
        $now = now('UTC');
        $classes = $this->mine($student)->get()->map(function ($c) use ($now) {
            $start = Carbon::parse($c->starts_at, 'UTC');
            $end = $start->copy()->addMinutes($c->duration_min);
            $c->state = $c->status === 'cancelled' ? 'cancelled' : ($now->gt($end) ? 'ended' : ($now->gte($start->copy()->subMinutes(self::JOIN_EARLY_MIN)) ? 'open' : 'later'));
            $c->ends_at = $end;
            return $c;
        });
        $attended = DB::table('online_class_attendance')->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])
            ->whereIn('class_id', $classes->pluck('id'))->get()->keyBy('class_id');
        $materials = DB::table('online_class_materials')->whereIn('class_id', $classes->pluck('id'))->orderBy('id')->get()->groupBy('class_id');
        $todayIst = now(OnlineClassController::TZ)->toDateString();

        return view('online-class.student.index', [
            'student' => $student,
            'today' => $classes->filter(fn ($c) => Carbon::parse($c->starts_at, 'UTC')->tz(OnlineClassController::TZ)->toDateString() === $todayIst && $c->state !== 'ended'),
            'upcoming' => $classes->filter(fn ($c) => $c->state === 'later' && Carbon::parse($c->starts_at, 'UTC')->tz(OnlineClassController::TZ)->toDateString() !== $todayIst),
            'past' => $classes->filter(fn ($c) => $c->state === 'ended')->sortByDesc('starts_at')->take(30),
            'attended' => $attended,
            'materials' => $materials,
        ]);
    }

    public function join(int $id)
    {
        $student = $this->student();
        if (!$student) {
            session(['student_return' => route('online-class')]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in with your student login to join the class.');
        }
        $class = $this->mine($student)->where('c.id', $id)->first();
        abort_unless($class, 404);
        $start = Carbon::parse($class->starts_at, 'UTC');
        $now = now('UTC');
        if ($class->status === 'cancelled') {
            return redirect()->route('online-class')->with('error', 'This class was cancelled.');
        }
        if ($now->lt($start->copy()->subMinutes(self::JOIN_EARLY_MIN)) || $now->gt($start->copy()->addMinutes($class->duration_min))) {
            return redirect()->route('online-class')->with('error', 'You can join from ' . self::JOIN_EARLY_MIN . ' minutes before the class starts until it ends.');
        }
        if (!$class->meet_url) {
            return redirect()->route('online-class')->with('error', 'The teacher has not added the class link yet. Please try again in a minute.');
        }

        $row = DB::table('online_class_attendance')->where('class_id', $id)->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->first();
        if ($row) {
            DB::table('online_class_attendance')->where('id', $row->id)->update(['join_count' => $row->join_count + 1, 'first_joined_at' => $row->first_joined_at ?? $now, 'updated_at' => now()]);
        } else {
            DB::table('online_class_attendance')->insert(['class_id' => $id, 'student_source' => $student['source'], 'enrollment_no' => $student['enrollment_no'],
                'student_name' => $student['name'], 'first_joined_at' => $now, 'join_count' => 1, 'created_at' => now(), 'updated_at' => now()]);
        }

        $url = $class->meet_url;
        if (str_contains($url, 'meet.jit.si')) {
            $url .= '#userInfo.displayName=' . rawurlencode('"' . trim($student['name'] . ' (' . $student['enrollment_no'] . ')') . '"');
        }

        return redirect()->away($url);
    }

    public function material(int $id, int $materialId)
    {
        $student = $this->student();
        abort_unless($student && $this->mine($student)->where('c.id', $id)->exists(), 403);

        return OnlineClassController::streamMaterial($id, $materialId);
    }

    /** Classes for this student's course, matching any session / batch / centre limit. */
    public static function mine(array $s)
    {
        return DB::table('online_classes as c')->leftJoin('staff_members as t', 't.id', '=', 'c.teacher_id')
            ->select('c.*', 't.name as teacher_name')
            ->where('c.course_name', $s['course'])
            ->where(fn ($w) => $w->whereNull('c.session')->orWhere('c.session', $s['session']))
            ->where(fn ($w) => $w->whereNull('c.batch_month')->orWhere('c.batch_month', $s['batch_month']))
            ->where(fn ($w) => $w->whereNull('c.institute_name')->orWhere('c.institute_name', $s['institute']))
            ->where('c.starts_at', '>=', now('UTC')->subDays(60))
            ->orderBy('c.starts_at');
    }
}
