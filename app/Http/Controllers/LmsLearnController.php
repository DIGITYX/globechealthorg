<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * LMS for students ("My Learning"): the published learning course of the
 * student's own course, a lesson player, and progress (opened / completed).
 */
class LmsLearnController extends Controller
{
    public function __construct(private ExamModeService $students)
    {
    }

    public function index()
    {
        $student = $this->student();
        if (!$student) {
            session(['student_return' => route('learn')]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to open My Learning.');
        }
        $courses = $this->courses($student)->map(fn ($c) => $c + $this->stats($c['id'], $student));

        return view('lms.learn.index', compact('student', 'courses'));
    }

    public function course(int $id, ?int $lessonId = null)
    {
        $student = $this->student();
        if (!$student) {
            session(['student_return' => route('learn-course', $id)]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to open My Learning.');
        }
        $course = $this->courses($student)->firstWhere('id', $id);
        abort_unless($course, 404);

        $modules = DB::table('lms_modules')->where('lms_course_id', $id)->orderBy('position')->orderBy('id')->get();
        $lessons = DB::table('lms_lessons')->whereIn('lms_module_id', $modules->pluck('id'))->where('is_published', true)->orderBy('position')->orderBy('id')->get();
        $byModule = $lessons->groupBy('lms_module_id');
        $ordered = $modules->flatMap(fn ($m) => $byModule[$m->id] ?? collect())->values();
        abort_if($ordered->isEmpty(), 404);
        $done = DB::table('lms_progress')->whereIn('lms_lesson_id', $lessons->pluck('id'))->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])
            ->whereNotNull('completed_at')->pluck('lms_lesson_id')->flip();

        // Open the requested lesson, else the first one not completed.
        $current = $lessonId ? $ordered->firstWhere('id', $lessonId) : ($ordered->first(fn ($l) => !isset($done[$l->id])) ?? $ordered->first());
        abort_unless($current, 404);
        $this->touch($current->id, $student, false);
        $i = $ordered->search(fn ($l) => $l->id === $current->id);

        return view('lms.learn.course', [
            'student' => $student, 'course' => $course, 'modules' => $modules, 'byModule' => $byModule, 'done' => $done,
            'current' => $current, 'prev' => $ordered[$i - 1] ?? null, 'next' => $ordered[$i + 1] ?? null,
            'total' => $ordered->count(), 'completed' => $done->count(),
        ]);
    }

    public function complete(Request $request, int $id, int $lessonId)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);
        $lesson = $this->lessonOf($id, $lessonId);
        $undo = $request->boolean('undo');
        $this->touch($lesson->id, $student, !$undo);
        if ($undo) {
            DB::table('lms_progress')->where('lms_lesson_id', $lesson->id)->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->update(['completed_at' => null]);
            return redirect()->route('learn-lesson', [$id, $lessonId]);
        }
        $next = $request->input('next');

        return $next && ctype_digit((string) $next) ? redirect()->route('learn-lesson', [$id, (int) $next]) : redirect()->route('learn-lesson', [$id, $lessonId])->with('success', 'Lesson completed.');
    }

    public function pdf(int $id, int $lessonId)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);

        return LmsManageController::streamPdf($this->lessonOf($id, $lessonId));
    }

    // ---------------------------------------------------------------------

    private function student(): ?array
    {
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            return null;
        }
        $s = ['source' => (string) session('student_type'), 'enrollment_no' => (string) session('student_enrollment'), 'name' => (string) session('student_name')];
        $profile = $this->students->profile($s['source'], $s['enrollment_no']);

        return $profile ? $s + $profile : null;
    }

    /** Published learning courses for the student's course (head-office content for now). */
    private function courses(array $s)
    {
        return DB::table('lms_courses')->where('status', 'published')->whereNull('institute_id')->where('course_name', $s['course'])
            ->orderBy('title')->get()->map(fn ($c) => (array) $c);
    }

    private function stats(int $courseId, array $s): array
    {
        $ids = DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')->where('m.lms_course_id', $courseId)->where('l.is_published', true)->pluck('l.id');
        $done = DB::table('lms_progress')->whereIn('lms_lesson_id', $ids)->where('student_source', $s['source'])->where('enrollment_no', $s['enrollment_no'])->whereNotNull('completed_at')->count();

        return ['total' => $ids->count(), 'done' => $done, 'pct' => $ids->count() ? (int) floor(100 * $done / $ids->count()) : 0];
    }

    private function lessonOf(int $courseId, int $lessonId): object
    {
        $l = DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
            ->where('l.id', $lessonId)->where('m.lms_course_id', $courseId)->where('l.is_published', true)->select('l.*')->first();
        abort_unless($l, 404);

        return $l;
    }

    private function touch(int $lessonId, array $s, bool $complete): void
    {
        $now = now('UTC');
        $key = ['lms_lesson_id' => $lessonId, 'student_source' => $s['source'], 'enrollment_no' => $s['enrollment_no']];
        $row = DB::table('lms_progress')->where($key)->first();
        if (!$row) {
            DB::table('lms_progress')->insert($key + ['first_opened_at' => $now, 'last_opened_at' => $now, 'completed_at' => $complete ? $now : null]);
            return;
        }
        DB::table('lms_progress')->where('id', $row->id)->update(['last_opened_at' => $now] + ($complete && !$row->completed_at ? ['completed_at' => $now] : []));
    }
}
