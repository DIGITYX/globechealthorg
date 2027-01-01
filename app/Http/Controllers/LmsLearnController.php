<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Services\StudentDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * LMS for students ("My Learning"): the published learning course of the
 * student's own course, a lesson player, practice quizzes, progress and a
 * completion certificate (QR-verifiable) once every lesson is done.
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

    public function course(Request $request, int $id, ?int $lessonId = null)
    {
        $student = $this->student();
        if (!$student) {
            session(['student_return' => route('learn-course', $id)]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to open My Learning.');
        }
        $course = $this->courses($student)->firstWhere('id', $id);
        abort_unless($course, 404);

        $modules = DB::table('lms_modules')->where('lms_course_id', $id)->orderBy('position')->orderBy('id')->get();
        $lessons = $this->visibleLessons($modules->pluck('id'));
        $byModule = $lessons->groupBy('lms_module_id');
        $ordered = $modules->flatMap(fn ($m) => $byModule[$m->id] ?? collect())->values();
        abort_if($ordered->isEmpty(), 404);
        $done = $this->doneIds($lessons->pluck('id'), $student);

        // Open the requested lesson, else the first one not completed.
        $current = $lessonId ? $ordered->firstWhere('id', $lessonId) : ($ordered->first(fn ($l) => !isset($done[$l->id])) ?? $ordered->first());
        abort_unless($current, 404);
        $this->touch($current->id, $student, false);
        $i = $ordered->search(fn ($l) => $l->id === $current->id);

        $quiz = null;
        if ($current->type === 'quiz') {
            $quiz = [
                'questions' => DB::table('lms_quiz_questions')->where('lms_lesson_id', $current->id)->orderBy('position')->orderBy('id')->get()
                    ->map(fn ($q) => ['id' => $q->id, 'question' => $q->question, 'options' => json_decode($q->options, true) ?: [], 'multi' => count(json_decode($q->correct, true) ?: []) > 1]),
                'best' => DB::table('lms_quiz_attempts')->where('lms_lesson_id', $current->id)->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->max('pct'),
                'tries' => DB::table('lms_quiz_attempts')->where('lms_lesson_id', $current->id)->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->count(),
                'result' => session('quiz_result.' . $current->id),
            ];
        }

        $submission = $current->type === 'assignment'
            ? DB::table('lms_submissions')->where('lms_lesson_id', $current->id)->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->first()
            : null;

        // Read it in your own language, where the council has checked and published
        // one. Unchecked translations are never offered here.
        $translations = $current->material_id ? \App\Support\LmsTranslate::available((int) $current->material_id) : [];
        $lang = (string) $request->query('lang', '');
        $translation = $translations[$lang] ?? null;

        return view('lms.learn.course', [
            'student' => $student, 'course' => $course, 'modules' => $modules, 'byModule' => $byModule, 'done' => $done,
            'current' => $current, 'prev' => $ordered[$i - 1] ?? null, 'next' => $ordered[$i + 1] ?? null,
            'total' => $ordered->count(), 'completed' => $done->count(), 'quiz' => $quiz, 'submission' => $submission,
            'translations' => $translations, 'lang' => $translation ? $lang : '', 'translation' => $translation,
        ]);
    }

    public function complete(Request $request, int $id, int $lessonId)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);
        $lesson = $this->lessonOf($id, $lessonId);
        abort_if(in_array($lesson->type, ['quiz', 'assignment'], true), 409, 'This lesson is completed by passing the quiz or submitting the assignment.');
        $undo = $request->boolean('undo');
        $this->touch($lesson->id, $student, !$undo);
        if ($undo) {
            DB::table('lms_progress')->where('lms_lesson_id', $lesson->id)->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->update(['completed_at' => null]);
            return redirect()->route('learn-lesson', [$id, $lessonId]);
        }
        $next = $request->input('next');

        return $next && ctype_digit((string) $next) ? redirect()->route('learn-lesson', [$id, (int) $next]) : redirect()->route('learn-lesson', [$id, $lessonId])->with('success', 'Lesson completed.');
    }

    /** Mark a practice quiz on the server; passing it completes the lesson. */
    public function quiz(Request $request, int $id, int $lessonId)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);
        $lesson = $this->lessonOf($id, $lessonId);
        abort_unless($lesson->type === 'quiz', 404);
        $questions = DB::table('lms_quiz_questions')->where('lms_lesson_id', $lesson->id)->orderBy('position')->orderBy('id')->get();
        abort_if($questions->isEmpty(), 404);

        $given = (array) $request->input('a', []);
        $score = 0;
        $review = [];
        foreach ($questions as $q) {
            $correct = json_decode($q->correct, true) ?: [];
            $mine = array_values(array_unique(array_map('intval', (array) ($given[$q->id] ?? []))));
            sort($mine);
            $ok = $mine === $correct;
            $score += $ok ? 1 : 0;
            $review[$q->id] = ['ok' => $ok, 'mine' => $mine, 'correct' => $correct, 'explanation' => $q->explanation];
        }
        $total = $questions->count();
        $pct = (int) floor(100 * $score / $total);
        $passed = $pct >= (int) ($lesson->quiz_pass_pct ?: 60);
        DB::table('lms_quiz_attempts')->insert([
            'lms_lesson_id' => $lesson->id, 'student_source' => $student['source'], 'enrollment_no' => $student['enrollment_no'],
            'score' => $score, 'total' => $total, 'pct' => $pct, 'passed' => $passed, 'answers' => json_encode($given), 'created_at' => now('UTC'),
        ]);
        if ($passed) {
            $this->touch($lesson->id, $student, true);
        }

        return redirect()->route('learn-lesson', [$id, $lessonId])
            ->with('quiz_result.' . $lesson->id, ['score' => $score, 'total' => $total, 'pct' => $pct, 'passed' => $passed, 'review' => $review]);
    }

    /** Hand in (or re-submit) an assignment: text and/or one file. Allowed until it is marked; a returned one can be sent again. */
    public function submit(Request $request, int $id, int $lessonId)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);
        $lesson = $this->lessonOf($id, $lessonId);
        abort_unless($lesson->type === 'assignment', 404);
        $key = ['lms_lesson_id' => $lesson->id, 'student_source' => $student['source'], 'enrollment_no' => $student['enrollment_no']];
        $existing = DB::table('lms_submissions')->where($key)->first();
        if ($existing && $existing->status === 'graded') {
            return back()->with('success', 'This assignment is already marked.');
        }
        $data = $request->validate([
            'answer' => 'nullable|string|max:20000',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);
        $hasFile = $request->hasFile('file');
        if (trim((string) ($data['answer'] ?? '')) === '' && !$hasFile && !($existing && $existing->file_path)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['answer' => 'Write your answer or attach a file.']);
        }
        $now = now('UTC');
        $row = ['student_name' => $student['name'], 'answer' => $data['answer'] ?? null, 'submitted_at' => $now,
            'is_late' => $lesson->due_at && $now->gt(\Illuminate\Support\Carbon::parse($lesson->due_at, 'UTC')), 'status' => 'submitted', 'updated_at' => now()];
        if ($hasFile) {
            if ($existing && $existing->file_path) {
                \Illuminate\Support\Facades\Storage::disk('local')->delete($existing->file_path);
            }
            $row['file_path'] = $request->file('file')->store('lms-submissions/' . $lesson->id, 'local');
            $row['file_name'] = \Illuminate\Support\Str::limit($request->file('file')->getClientOriginalName(), 180, '');
        }
        if ($existing) {
            DB::table('lms_submissions')->where('id', $existing->id)->update($row + ['times_submitted' => $existing->times_submitted + 1]);
        } else {
            DB::table('lms_submissions')->insert($key + $row + ['created_at' => now()]);
        }
        $this->touch($lesson->id, $student, true);

        return redirect()->route('learn-lesson', [$id, $lessonId])->with('success', 'Assignment submitted. Your teacher will mark it.');
    }

    public function myFile(int $id, int $lessonId)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);
        $sub = DB::table('lms_submissions')->where('lms_lesson_id', $lessonId)->where('student_source', $student['source'])->where('enrollment_no', $student['enrollment_no'])->first();
        abort_unless($sub, 404);

        return LmsManageController::streamSubmission($sub);
    }

    public function pdf(int $id, int $lessonId)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);

        return LmsManageController::streamPdf($this->lessonOf($id, $lessonId));
    }

    /** AI lecture of a study-material lesson (audio, video or the video's poster). */
    public function lecture(int $id, int $lessonId, string $kind)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);

        return \App\Support\LmsMedia::stream(self::materialOf($this->lessonOf($id, $lessonId)), $kind);
    }

    /** Notes PDF of a study-material lesson, with the student's name and enrollment no. on every page. */
    public function notesPdf(int $id, int $lessonId)
    {
        $student = $this->student();
        abort_unless($student && $this->courses($student)->firstWhere('id', $id), 403);

        return \App\Support\LmsMedia::pdf(self::materialOf($this->lessonOf($id, $lessonId)), trim($student['name'] . ' (' . $student['enrollment_no'] . ')'));
    }

    public static function materialOf(object $lesson): object
    {
        $m = $lesson->material_id ? DB::table('lms_materials')->where('id', $lesson->material_id)->where('is_published', true)->first() : null;
        abort_unless($m, 404);

        return $m;
    }

    /** Certificate of completion, issued once every lesson is done (QR-verifiable, same record on every visit). */
    public function certificate(int $id)
    {
        $student = $this->student();
        if (!$student) {
            return redirect()->route('Studentlogin');
        }
        $course = $this->courses($student)->firstWhere('id', $id);
        abort_unless($course, 404);
        $stats = $this->stats($id, $student);
        if (!$stats['total'] || $stats['done'] < $stats['total']) {
            return redirect()->route('learn-course', $id)->with('success', 'Complete every lesson to get your certificate (' . $stats['done'] . ' of ' . $stats['total'] . ' done).');
        }
        $completedOn = DB::table('lms_progress as p')->join('lms_lessons as l', 'l.id', '=', 'p.lms_lesson_id')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
            ->where('m.lms_course_id', $id)->where('p.student_source', $student['source'])->where('p.enrollment_no', $student['enrollment_no'])->max('p.completed_at');

        $docs = app(StudentDocumentService::class);
        $doc = $docs->issue($student['enrollment_no'], $student['source'], 'lms_certificate', 'lms:' . $id, null, [
            'student_name' => $student['name'], 'course_title' => $course['title'], 'course_name' => $course['course_name'],
            'completed_on' => \Illuminate\Support\Carbon::parse($completedOn)->tz('Asia/Kolkata')->toDateString(), 'lessons' => $stats['total'],
        ]);

        return view('lms.learn.certificate', ['doc' => $doc, 'meta' => $doc->metadata ?? [], 'qr' => $docs->qrImagePng($doc), 'course' => $course]);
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
    public static function courses(array $s)
    {
        // Course names are typed by hand in each batch's table: ignore case and extra spaces.
        $name = mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) ($s['course'] ?? ''))));

        return DB::table('lms_courses')->where('status', 'published')->whereNull('institute_id')
            ->whereRaw("LOWER(TRIM(REGEXP_REPLACE(course_name, '[[:space:]]+', ' '))) = ?", [$name])
            ->orderBy('title')->get()->map(fn ($c) => (array) $c);
    }

    /** Published lessons; a quiz counts only once it has questions. */
    public static function visibleLessons($moduleIds)
    {
        $withQuestions = DB::table('lms_quiz_questions')->distinct()->pluck('lms_lesson_id')->flip();

        return DB::table('lms_lessons')->whereIn('lms_module_id', $moduleIds)->where('is_published', true)->orderBy('position')->orderBy('id')->get()
            ->filter(fn ($l) => $l->type !== 'quiz' || isset($withQuestions[$l->id]))->values();
    }

    public static function doneIds($lessonIds, array $s)
    {
        return DB::table('lms_progress')->whereIn('lms_lesson_id', $lessonIds)->where('student_source', $s['source'])->where('enrollment_no', $s['enrollment_no'])
            ->whereNotNull('completed_at')->pluck('lms_lesson_id')->flip();
    }

    public static function stats(int $courseId, array $s): array
    {
        $ids = self::visibleLessons(DB::table('lms_modules')->where('lms_course_id', $courseId)->pluck('id'))->pluck('id');
        $done = self::doneIds($ids, $s)->count();

        return ['total' => $ids->count(), 'done' => $done, 'pct' => $ids->count() ? (int) floor(100 * $done / $ids->count()) : 0];
    }

    public static function lessonOf(int $courseId, int $lessonId): object
    {
        $l = DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
            ->where('l.id', $lessonId)->where('m.lms_course_id', $courseId)->where('l.is_published', true)->select('l.*')->first();
        abort_unless($l, 404);

        return $l;
    }

    public static function touch(int $lessonId, array $s, bool $complete): void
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
