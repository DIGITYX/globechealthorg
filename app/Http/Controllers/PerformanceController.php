<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Services\FeeService;
use App\Support\PerformanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Student performance report.
 *   Students: /my-progress (own report).
 *   Teachers, Academic Admins, admin, study centres (own students): find a
 *   student, open the report, or see a whole class with warnings.
 */
class PerformanceController extends Controller
{
    private const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    public function mine()
    {
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            session(['student_return' => route('my-progress')]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to see your progress.');
        }

        return view('performance.mine', ['r' => PerformanceService::forStudent((string) session('student_type'), (string) session('student_enrollment'))]);
    }

    public function index(Request $request, FeeService $fees)
    {
        $actor = AttendanceController::actor();
        $q = trim((string) $request->query('q', ''));
        $found = $q !== '' ? $fees->searchStudents($q, 40)->when($actor['institute'], fn ($c) => $c->where('institute', $actor['institute']))->values() : null;
        $f = [
            'course' => (string) $request->query('course', ''), 'session' => (string) $request->query('session', ''),
            'batch' => in_array($request->query('batch'), self::MONTHS, true) ? $request->query('batch') : '',
            'institute' => $actor['institute'] ?? (string) $request->query('institute', ''), 'only' => $request->query('only') === 'flagged',
        ];
        $group = null;
        if ($f['course']) {
            $group = PerformanceService::forGroup($f['course'], $f['session'] ?: null, $f['batch'] ?: null, $f['institute'] ?: null);
            if ($request->query('export') === 'csv') {
                return $this->csv($group, $f['course']);
            }
        }

        return view('performance.index', compact('actor', 'q', 'found', 'f', 'group') + [
            'courses' => DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name')->unique()->values(),
            'sessions' => DB::table('academic_sessions')->orderByDesc('session_name')->pluck('session_name'),
            'institutes' => $actor['institute'] ? collect([$actor['institute']]) : DB::table('add_institute')->orderBy('institute_name')->pluck('institute_name'),
            'months' => self::MONTHS,
        ]);
    }

    public function show(string $source, string $enr)
    {
        $actor = AttendanceController::actor();
        abort_unless(isset(ExamModeService::SOURCES[$source]), 404);
        $profile = app(ExamModeService::class)->profile($source, $enr);
        abort_unless($profile, 404);
        abort_if($actor['institute'] && ($profile['institute'] ?? null) !== $actor['institute'], 403);

        return view('performance.show', ['actor' => $actor, 'r' => PerformanceService::forStudent($source, $enr)]);
    }

    private function csv($group, string $course)
    {
        return response()->streamDownload(function () use ($group) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Enrollment no', 'Name', 'Centre', 'Attendance %', 'Learning done %', 'Quiz average %', 'Online exams', 'Exams passed %', 'Latest result %', 'Warnings']);
            foreach ($group as $s) {
                fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v, [
                    $s['enrollment_no'], trim((string) $s['name']), $s['institute'], $s['att'], $s['lms'], $s['quiz'], $s['exams'], $s['exam_pass'], $s['result'], implode('; ', $s['flags']),
                ]));
            }
            fclose($out);
        }, 'performance-' . Str::slug($course) . '-' . now('Asia/Kolkata')->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
