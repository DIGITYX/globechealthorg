<?php

namespace App\Http\Controllers;

use App\Support\ExamActor;
use App\Support\YoutubeChannel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * LMS authoring (admin, Academic Admin, Teacher). A learning course belongs to
 * a course in the course master; its modules start from that course's
 * syllabus subjects. Teachers add and edit lessons; publishing a course is
 * for the admin or an Academic Admin.
 */
class LmsManageController extends Controller
{
    public const TYPES = ['video' => 'Video (YouTube)', 'pdf' => 'PDF notes', 'text' => 'Reading (text)', 'link' => 'Web link', 'quiz' => 'Practice quiz', 'assignment' => 'Assignment'];

    public function index()
    {
        $actor = OnlineClassController::actor();
        $courses = DB::table('lms_courses as c')->whereNull('c.institute_id')
            ->select('c.*')
            ->selectSub(DB::table('lms_modules')->whereColumn('lms_course_id', 'c.id')->selectRaw('COUNT(*)'), 'modules')
            ->selectSub(DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')->whereColumn('m.lms_course_id', 'c.id')->selectRaw('COUNT(*)'), 'lessons')
            ->orderBy('c.course_name')->get();
        $taken = $courses->pluck('course_name')->all();
        $choices = DB::table('create_courses')->whereNotIn('academic_course_name', $taken)->orderBy('academic_course_name')->pluck('academic_course_name');
        $withSyllabus = DB::table('syllabus')->distinct()->pluck('course')
            ->merge(DB::table('clg_subject')->where('deleted', 0)->distinct()->pluck('courseName'))->unique()->flip();
        $buildable = $choices->filter(fn ($c) => isset($withSyllabus[$c]))->count();

        return view('lms.manage.index', compact('actor', 'courses', 'choices', 'withSyllabus', 'buildable'));
    }

    /** New learning course; modules are created from the syllabus subjects (term order). */
    public function store(Request $request)
    {
        $actor = $this->manager();
        $data = $request->validate(['course_name' => ['required', 'string', Rule::exists('create_courses', 'academic_course_name')]]);
        abort_if(DB::table('lms_courses')->whereNull('institute_id')->where('course_name', $data['course_name'])->exists(), 409, 'This course already has a learning course.');

        $id = DB::transaction(fn () => $this->buildCourse($data['course_name'], $actor));
        ExamActor::audit('lms.course_created', 'lms:' . $id, $data);

        return redirect()->route('lms-course', $id)->with('success', 'Learning course created as a draft. Add lessons to its modules, then publish.');
    }

    /**
     * Draft learning courses for every course that has a syllabus but no learning
     * course yet. A learning course that still has no lesson at all (e.g. one made
     * before the syllabus existed) is rebuilt from the syllabus as well.
     */
    public function storeAll()
    {
        $actor = $this->manager();
        $made = $rebuilt = 0;
        $existing = DB::table('lms_courses')->whereNull('institute_id')->pluck('id', 'course_name');
        foreach (self::allCourseNames() as $name) {
            if ($this->subjectsFor($name)->isEmpty()) {
                continue;
            }
            if (isset($existing[$name])) {
                $cid = $existing[$name];
                $moduleIds = DB::table('lms_modules')->where('lms_course_id', $cid)->pluck('id');
                if (DB::table('lms_lessons')->whereIn('lms_module_id', $moduleIds)->exists()) {
                    continue;
                }
                DB::transaction(function () use ($cid, $moduleIds, $name) {
                    DB::table('lms_modules')->whereIn('id', $moduleIds)->delete();
                    $this->addSyllabusModules($cid, $name);
                });
                $rebuilt++;
                continue;
            }
            DB::transaction(fn () => $this->buildCourse($name, $actor));
            $made++;
        }
        ExamActor::audit('lms.courses_built_from_syllabus', 'lms:all', ['created' => $made, 'rebuilt' => $rebuilt]);

        return back()->with('success', "Draft learning courses created: {$made}" . ($rebuilt ? ", rebuilt from the syllabus: {$rebuilt}" : '') . '. Each subject is a module with a "Syllabus guide" lesson; add videos, notes and quizzes, then publish.');
    }

    /**
     * Course names to build learning courses for: the course master plus every course name
     * students of the 22-26 and Old batches actually have (those tables use their own names).
     * Names that differ only in case or spacing from one already listed are skipped.
     */
    public static function allCourseNames()
    {
        $norm = fn ($n) => mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $n)));
        $names = DB::table('create_courses')->orderBy('academic_course_name')->pluck('academic_course_name');
        foreach (\App\Services\ExamModeService::SOURCES as $src => $def) {
            $col = \App\Services\ExamModeService::COURSE_COLS[$src][0] ?? null;
            if ($col && \Illuminate\Support\Facades\Schema::hasTable($def[0])) {
                $names = $names->merge(DB::table($def[0])->whereNotNull($col)->where($col, '!=', '')->distinct()->pluck($col));
            }
        }
        $existing = DB::table('lms_courses')->whereNull('institute_id')->pluck('course_name')->map($norm)->flip();

        return $names->map(fn ($n) => trim((string) $n))->unique(fn ($n) => $norm($n))
            ->reject(fn ($n) => isset($existing[$norm($n)]) && !DB::table('lms_courses')->whereNull('institute_id')->where('course_name', $n)->exists())->values();
    }

    /** Creates one draft learning course with its modules; returns its id. */
    private function buildCourse(string $name, array $actor): int
    {
        $id = DB::table('lms_courses')->insertGetId([
            'course_name' => $name, 'title' => $name, 'status' => 'draft',
            'summary' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) DB::table('create_courses')->where('academic_course_name', $name)->value('programme_overview')), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), 1000, '…') ?: null,
            'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now(),
        ]);
        if (!$this->addSyllabusModules($id, $name)) {
            DB::table('lms_modules')->insert(['lms_course_id' => $id, 'title' => 'Introduction', 'position' => 1, 'created_at' => now(), 'updated_at' => now()]);
        }

        return $id;
    }

    /** One module per syllabus subject, each with a "Syllabus guide" reading lesson. Returns the module count. */
    private function addSyllabusModules(int $courseId, string $name): int
    {
        $subjects = $this->subjectsFor($name);
        foreach ($subjects as $i => $s) {
            $moduleId = DB::table('lms_modules')->insertGetId(['lms_course_id' => $courseId, 'title' => $s['title'], 'term' => $s['term'], 'subject_code' => $s['code'],
                'position' => $i + 1, 'created_at' => now(), 'updated_at' => now()]);
            if ($s['guide'] !== '') {
                DB::table('lms_lessons')->insert(['lms_module_id' => $moduleId, 'title' => 'Syllabus guide – ' . $s['title'], 'type' => 'text', 'body' => $s['guide'],
                    'position' => 1, 'is_published' => true, 'created_by_type' => 'system', 'created_by' => 0, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        return $subjects->count();
    }

    /**
     * Syllabus subjects of a course in teaching order: the New-course `syllabus`
     * table first (it has the topic lists), else the 22-26 `clg_subject` table.
     */
    private function subjectsFor(string $name)
    {
        static $cache = [];
        if (isset($cache[$name])) {
            return $cache[$name];
        }
        $rows = DB::table('syllabus')->where('course', $name)->orderBy('id')->get(['subject_name', 'subject_code', 'year', 'semester', 'topic']);
        if ($rows->isNotEmpty()) {
            return $cache[$name] = $rows->map(fn ($r) => ['title' => self::niceTitle($r->subject_name), 'code' => $r->subject_code,
                'term' => $r->semester ?: $r->year, 'guide' => self::htmlToText((string) $r->topic)])->values();
        }
        $subjects = DB::table('clg_subject')->where('deleted', 0)->where('courseName', $name)->orderBy('id')->get(['subject', 'subject_code', 'term', 'topic']);
        if ($subjects->isEmpty()) {
            $subjects = DB::table('clg_subject_old')->where('deleted', 0)->where('courseName', $name)->orderBy('id')->get(['subject', 'subject_code', 'term', 'topic']);
        }
        $termOrder = ['first year', 'second year', 'third year', '1st semester', 'first semester', '2nd semester', 'second semester', '3rd semester', 'third semester', '4th semester', 'fourth semester', '5th semester', 'fifth semester', '6th semester', 'sixth semester'];
        $rank = fn ($t) => ($p = array_search(strtolower(trim((string) $t)), $termOrder, true)) === false ? 99 : $p;

        return $cache[$name] = $subjects->sortBy(fn ($s) => [$rank($s->term), $s->subject_code])->values()
            ->map(fn ($s) => ['title' => self::niceTitle($s->subject), 'code' => $s->subject_code, 'term' => $s->term, 'guide' => self::htmlToText((string) $s->topic)])->values();
    }

    /** "HUMAN ANATOMY & PHYSIOLOGY" → "Human Anatomy & Physiology" (known abbreviations stay upper case). */
    private static function niceTitle(string $t): string
    {
        $t = trim($t);
        if ($t === '' || mb_strtoupper($t) !== $t) {
            return $t;
        }
        $keep = ['ICU', 'OT', 'CSSD', 'ECG', 'EEG', 'AI', 'IT', 'HR', 'EHR', 'EMR', 'BLS', 'ALS', 'IPC', 'HIV', 'AIDS', 'NIOS', 'CPR', 'AED', 'MCH', 'NCD', 'ECCE', 'IVF', 'ART', 'PPE', 'CT', 'MRI', 'ENT', 'OPD', 'IPD', 'ADL', 'CBR', 'IOT', 'ICD', 'CPT', 'TB', 'II', 'III', 'IV', 'I'];
        $words = preg_split('/(\s+|-|\/|\()/u', mb_convert_case(mb_strtolower($t), MB_CASE_TITLE), -1, PREG_SPLIT_DELIM_CAPTURE);
        foreach ($words as &$w) {
            if (in_array(mb_strtoupper($w), $keep, true)) {
                $w = mb_strtoupper($w);
            } elseif (in_array($w, ['And', 'Of', 'In', 'For', 'The', 'To', 'With', 'On'], true)) {
                $w = mb_strtolower($w);
            }
        }
        $out = implode('', $words);

        return mb_strtoupper(mb_substr($out, 0, 1)) . mb_substr($out, 1);
    }

    /** Syllabus topic HTML → plain text for a reading lesson (headings, paragraphs, bullet lines). */
    private static function htmlToText(string $html): string
    {
        $h = preg_replace('#<h[1-6][^>]*>(.*?)</h[1-6]>#is', "\n\n$1\n", $html);
        $h = preg_replace('#<li[^>]*>(.*?)</li>#is', "• $1\n", $h);
        $h = preg_replace('#</(p|ul|ol)>#i', "\n\n", $h);
        $h = preg_replace('#<br\s*/?>#i', "\n", $h);
        $t = html_entity_decode(strip_tags($h), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $t = preg_replace("/[ \t]+\n/", "\n", $t);
        $t = preg_replace("/\n{3,}/", "\n\n", $t);

        return trim($t);
    }

    public function course(int $id)
    {
        $course = $this->findCourse($id);
        $modules = DB::table('lms_modules')->where('lms_course_id', $id)->orderBy('position')->orderBy('id')->get();
        $lessons = DB::table('lms_lessons')->whereIn('lms_module_id', $modules->pluck('id'))->orderBy('position')->orderBy('id')->get()->groupBy('lms_module_id');
        $questions = DB::table('lms_quiz_questions')->whereIn('lms_lesson_id', $lessons->flatten()->where('type', 'quiz')->pluck('id'))->orderBy('position')->orderBy('id')->get()
            ->map(function ($q) { $q->options = json_decode($q->options, true) ?: []; $q->correct = json_decode($q->correct, true) ?: []; return $q; })->groupBy('lms_lesson_id');
        $learners = DB::table('lms_progress as p')->join('lms_lessons as l', 'l.id', '=', 'p.lms_lesson_id')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
            ->where('m.lms_course_id', $id)->distinct()->count(DB::raw("CONCAT(p.student_source,'|',p.enrollment_no)"));

        return view('lms.manage.course', ['actor' => OnlineClassController::actor(), 'course' => $course, 'modules' => $modules, 'lessons' => $lessons, 'questions' => $questions, 'types' => self::TYPES, 'learners' => $learners]);
    }

    public function update(Request $request, int $id)
    {
        $this->manager();
        $this->findCourse($id);
        $data = $request->validate(['title' => 'required|string|max:255', 'summary' => 'nullable|string|max:5000', 'status' => 'required|in:draft,published']);
        if ($data['status'] === 'published' && !DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')->where('m.lms_course_id', $id)->where('l.is_published', true)->exists()) {
            return back()->with('failed', 'Add at least one lesson before publishing.');
        }
        DB::table('lms_courses')->where('id', $id)->update($data + ['updated_at' => now()]);
        ExamActor::audit('lms.course_updated', 'lms:' . $id, ['status' => $data['status']]);

        return back()->with('success', $data['status'] === 'published' ? 'Saved. Students of this course now see it in My Learning.' : 'Saved as a draft (students do not see it).');
    }

    public function addModule(Request $request, int $id)
    {
        $this->findCourse($id);
        $data = $request->validate(['title' => 'required|string|max:255']);
        $pos = (int) DB::table('lms_modules')->where('lms_course_id', $id)->max('position') + 1;
        DB::table('lms_modules')->insert(['lms_course_id' => $id, 'title' => $data['title'], 'position' => $pos, 'created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Module added.');
    }

    public function updateModule(Request $request, int $id, int $moduleId)
    {
        $this->findModule($id, $moduleId);
        $data = $request->validate(['title' => 'required|string|max:255']);
        DB::table('lms_modules')->where('id', $moduleId)->update(['title' => $data['title'], 'updated_at' => now()]);

        return back()->with('success', 'Module renamed.');
    }

    public function deleteModule(int $id, int $moduleId)
    {
        $this->manager();
        $this->findModule($id, $moduleId);
        $files = DB::table('lms_lessons')->where('lms_module_id', $moduleId)->whereNotNull('file_path')->pluck('file_path');
        DB::table('lms_modules')->where('id', $moduleId)->delete();
        Storage::disk('local')->delete($files->all());
        ExamActor::audit('lms.module_deleted', 'lms:' . $id, ['module' => $moduleId]);

        return back()->with('success', 'Module and its lessons removed.');
    }

    public function moveModule(Request $request, int $id, int $moduleId)
    {
        $this->findModule($id, $moduleId);
        $this->move('lms_modules', 'lms_course_id', $id, $moduleId, $request->input('dir') === 'up' ? -1 : 1);

        return back();
    }

    public function storeLesson(Request $request, int $id, int $moduleId)
    {
        $actor = OnlineClassController::actor();
        $this->findModule($id, $moduleId);
        $row = $this->lessonData($request, null);
        $row['position'] = (int) DB::table('lms_lessons')->where('lms_module_id', $moduleId)->max('position') + 1;
        DB::table('lms_lessons')->insert($row + ['lms_module_id' => $moduleId, 'created_by_type' => $actor['type'], 'created_by' => $actor['id'], 'created_at' => now(), 'updated_at' => now()]);
        ExamActor::audit('lms.lesson_added', 'lms:' . $id, ['module' => $moduleId, 'type' => $row['type']]);

        return back()->with('success', 'Lesson added.');
    }

    public function updateLesson(Request $request, int $id, int $lessonId)
    {
        $lesson = $this->findLesson($id, $lessonId);
        $row = $this->lessonData($request, $lesson);
        DB::table('lms_lessons')->where('id', $lessonId)->update($row + ['updated_at' => now()]);

        return back()->with('success', 'Lesson saved.');
    }

    public function deleteLesson(int $id, int $lessonId)
    {
        $lesson = $this->findLesson($id, $lessonId);
        DB::table('lms_lessons')->where('id', $lessonId)->delete();
        if ($lesson->file_path) {
            Storage::disk('local')->delete($lesson->file_path);
        }
        ExamActor::audit('lms.lesson_deleted', 'lms:' . $id, ['lesson' => $lessonId]);

        return back()->with('success', 'Lesson removed.');
    }

    public function moveLesson(Request $request, int $id, int $lessonId)
    {
        $lesson = $this->findLesson($id, $lessonId);
        $this->move('lms_lessons', 'lms_module_id', $lesson->lms_module_id, $lessonId, $request->input('dir') === 'up' ? -1 : 1);

        return back();
    }

    /** Quiz question: text, 2-6 options (one per line), the correct option number(s), optional explanation. */
    public function addQuestion(Request $request, int $id, int $lessonId)
    {
        $lesson = $this->findLesson($id, $lessonId);
        abort_unless($lesson->type === 'quiz', 409);
        $data = $request->validate([
            'question' => 'required|string|max:2000',
            'options' => 'required|string|max:3000',
            'correct' => ['required', 'string', 'max:20', 'regex:/^\s*\d(\s*,\s*\d)*\s*$/'],
            'explanation' => 'nullable|string|max:2000',
        ], ['correct.regex' => 'Write the number of the correct option, e.g. 2 (or 1,3 when more than one is correct).']);
        $options = array_values(array_filter(array_map('trim', preg_split('/\R/', $data['options'])), fn ($o) => $o !== ''));
        if (count($options) < 2 || count($options) > 6) {
            throw \Illuminate\Validation\ValidationException::withMessages(['options' => 'Give 2 to 6 options, one per line.']);
        }
        $correct = array_values(array_unique(array_map(fn ($n) => (int) trim($n) - 1, explode(',', $data['correct']))));
        foreach ($correct as $c) {
            if ($c < 0 || $c >= count($options)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['correct' => 'The correct option number must be between 1 and ' . count($options) . '.']);
            }
        }
        sort($correct);
        DB::table('lms_quiz_questions')->insert([
            'lms_lesson_id' => $lessonId, 'question' => $data['question'], 'options' => json_encode($options), 'correct' => json_encode($correct),
            'explanation' => $data['explanation'] ?? null, 'position' => (int) DB::table('lms_quiz_questions')->where('lms_lesson_id', $lessonId)->max('position') + 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return back()->with('success', 'Question added.');
    }

    public function deleteQuestion(int $id, int $questionId)
    {
        $q = DB::table('lms_quiz_questions')->where('id', $questionId)->first();
        abort_unless($q, 404);
        $this->findLesson($id, (int) $q->lms_lesson_id);
        DB::table('lms_quiz_questions')->where('id', $questionId)->delete();

        return back()->with('success', 'Question removed.');
    }

    /** Assignment submissions of a learning course (pending first). */
    public function submissions(Request $request, int $id)
    {
        $course = $this->findCourse($id);
        $assignments = DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
            ->where('m.lms_course_id', $id)->where('l.type', 'assignment')->orderBy('m.position')->orderBy('l.position')->get(['l.*', 'm.title as module_title']);
        $filter = in_array($request->query('show'), ['pending', 'graded', 'returned', 'all'], true) ? $request->query('show') : 'pending';
        $subs = DB::table('lms_submissions')->whereIn('lms_lesson_id', $assignments->pluck('id'))
            ->when($filter === 'pending', fn ($q) => $q->where('status', 'submitted'))
            ->when(in_array($filter, ['graded', 'returned'], true), fn ($q) => $q->where('status', $filter))
            ->orderByRaw("FIELD(status, 'submitted', 'returned', 'graded')")->orderBy('submitted_at')->get()->groupBy('lms_lesson_id');
        $counts = DB::table('lms_submissions')->whereIn('lms_lesson_id', $assignments->pluck('id'))->select('status', DB::raw('COUNT(*) n'))->groupBy('status')->pluck('n', 'status');

        return view('lms.manage.submissions', ['actor' => OnlineClassController::actor(), 'course' => $course, 'assignments' => $assignments, 'subs' => $subs, 'filter' => $filter, 'counts' => $counts]);
    }

    /** Mark a submission, or return it for rework (the lesson becomes incomplete again for the student). */
    public function grade(Request $request, int $id, int $submissionId)
    {
        $actor = OnlineClassController::actor();
        $sub = $this->findSubmission($id, $submissionId);
        $lesson = DB::table('lms_lessons')->where('id', $sub->lms_lesson_id)->first();
        $data = $request->validate([
            'action' => 'required|in:grade,return',
            'marks' => 'nullable|required_if:action,grade|numeric|min:0|max:' . (int) ($lesson->max_marks ?: 1000),
            'feedback' => 'nullable|required_if:action,return|string|max:3000',
        ], ['feedback.required_if' => 'Write what the student should change.']);
        DB::table('lms_submissions')->where('id', $sub->id)->update([
            'status' => $data['action'] === 'grade' ? 'graded' : 'returned',
            'marks' => $data['action'] === 'grade' ? $data['marks'] : null,
            'feedback' => $data['feedback'] ?? null,
            'graded_by_type' => $actor['type'], 'graded_by' => $actor['id'], 'graded_at' => now('UTC'), 'updated_at' => now(),
        ]);
        if ($data['action'] === 'return') {
            DB::table('lms_progress')->where('lms_lesson_id', $sub->lms_lesson_id)->where('student_source', $sub->student_source)->where('enrollment_no', $sub->enrollment_no)->update(['completed_at' => null]);
        }
        ExamActor::audit('lms.submission_' . $data['action'], 'lms:' . $id, ['submission' => $sub->id]);
        \App\Support\Notify::student($sub->student_source, $sub->enrollment_no,
            ($data['action'] === 'grade' ? 'Assignment marked: ' : 'Assignment returned for rework: ') . ($lesson->title ?? 'assignment'),
            $data['action'] === 'grade' ? null : 'Please read the teacher\'s comments and submit again.', route('learn'), 'journal-check');

        return back()->with('success', $data['action'] === 'grade' ? 'Marks saved.' : 'Returned to the student for rework.');
    }

    public function submissionFile(int $id, int $submissionId)
    {
        $sub = $this->findSubmission($id, $submissionId);

        return self::streamSubmission($sub);
    }

    public static function streamSubmission(object $sub)
    {
        abort_unless($sub->file_path && Storage::disk('local')->exists($sub->file_path), 404);
        $name = preg_replace('/[^A-Za-z0-9._ -]/', '_', (string) ($sub->file_name ?: 'submission'));

        return response()->download(Storage::disk('local')->path($sub->file_path), $name, ['X-Content-Type-Options' => 'nosniff']);
    }

    private function findSubmission(int $id, int $submissionId): object
    {
        $this->findCourse($id);
        $sub = DB::table('lms_submissions as s')->join('lms_lessons as l', 'l.id', '=', 's.lms_lesson_id')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
            ->where('s.id', $submissionId)->where('m.lms_course_id', $id)->select('s.*')->first();
        abort_unless($sub, 404);

        return $sub;
    }

    /** PDF of a lesson for staff preview. */
    public function file(int $id, int $lessonId)
    {
        $lesson = $this->findLesson($id, $lessonId);

        return self::streamPdf($lesson);
    }

    public static function streamPdf(object $lesson)
    {
        abort_unless($lesson->file_path && Storage::disk('local')->exists($lesson->file_path), 404);

        return response()->file(Storage::disk('local')->path($lesson->file_path), [
            'Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="lesson-' . $lesson->id . '.pdf"',
            'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=300',
        ]);
    }

    // ---------------------------------------------------------------------

    private function lessonData(Request $request, ?object $lesson): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'youtube' => 'nullable|required_if:type,video|string|max:300',
            'pdf' => [$lesson && $lesson->file_path ? 'nullable' : 'required_if:type,pdf', 'nullable', 'file', 'mimes:pdf', 'max:15360'],
            'url' => 'nullable|required_if:type,link|url|max:500',
            'body' => 'nullable|required_if:type,text,assignment|string|max:60000',
            'due_local' => 'nullable|date',
            'max_marks' => 'nullable|integer|min:1|max:1000',
            'duration_min' => 'nullable|integer|min:1|max:600',
            'quiz_pass_pct' => 'nullable|integer|min:1|max:100',
            'is_published' => 'nullable|boolean',
        ]);
        $row = ['title' => $data['title'], 'type' => $data['type'], 'duration_min' => $data['duration_min'] ?? null, 'is_published' => (bool) ($data['is_published'] ?? true),
            'quiz_pass_pct' => $data['type'] === 'quiz' ? (int) ($data['quiz_pass_pct'] ?? 60) : null,
            'youtube_id' => null, 'url' => null, 'body' => null,
            'due_at' => $data['type'] === 'assignment' && !empty($data['due_local']) ? \Illuminate\Support\Carbon::parse($data['due_local'], 'Asia/Kolkata')->utc() : null,
            'max_marks' => $data['type'] === 'assignment' ? (int) ($data['max_marks'] ?? 10) : null];
        if ($data['type'] === 'video') {
            $yid = YoutubeChannel::idFromUrl($data['youtube']) ?? (preg_match('/^[A-Za-z0-9_-]{11}$/', trim($data['youtube'])) ? trim($data['youtube']) : null);
            if (!$yid) {
                throw \Illuminate\Validation\ValidationException::withMessages(['youtube' => 'That is not a YouTube video link. Paste a link like https://www.youtube.com/watch?v=…']);
            }
            $row['youtube_id'] = $yid;
        } elseif ($data['type'] === 'link') {
            $row['url'] = $data['url'];
        } elseif (in_array($data['type'], ['text', 'assignment'], true)) {
            $row['body'] = $data['body'];
        }
        if ($data['type'] === 'pdf' && $request->hasFile('pdf')) {
            if ($lesson && $lesson->file_path) {
                Storage::disk('local')->delete($lesson->file_path);
            }
            $row['file_path'] = $request->file('pdf')->store('lms', 'local');
        } elseif ($data['type'] !== 'pdf' && $lesson && $lesson->file_path) {
            Storage::disk('local')->delete($lesson->file_path);
            $row['file_path'] = null;
        }

        return $row;
    }

    private function move(string $table, string $parentCol, int $parentId, int $rowId, int $dir): void
    {
        $rows = DB::table($table)->where($parentCol, $parentId)->orderBy('position')->orderBy('id')->pluck('id')->all();
        $i = array_search($rowId, $rows, true);
        $j = $i + $dir;
        if ($i === false || $j < 0 || $j >= count($rows)) {
            return;
        }
        [$rows[$i], $rows[$j]] = [$rows[$j], $rows[$i]];
        foreach ($rows as $pos => $rid) {
            DB::table($table)->where('id', $rid)->update(['position' => $pos + 1]);
        }
    }

    private function manager(): array
    {
        $actor = OnlineClassController::actor();
        abort_unless($actor && $actor['manager'], 403, 'Only the admin or an Academic Admin can do this.');

        return $actor;
    }

    private function findCourse(int $id): object
    {
        $c = DB::table('lms_courses')->where('id', $id)->whereNull('institute_id')->first();
        abort_unless($c, 404);

        return $c;
    }

    private function findModule(int $id, int $moduleId): object
    {
        $this->findCourse($id);
        $m = DB::table('lms_modules')->where('id', $moduleId)->where('lms_course_id', $id)->first();
        abort_unless($m, 404);

        return $m;
    }

    private function findLesson(int $id, int $lessonId): object
    {
        $l = DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
            ->where('l.id', $lessonId)->where('m.lms_course_id', $id)->select('l.*')->first();
        abort_unless($l, 404);

        return $l;
    }
}
