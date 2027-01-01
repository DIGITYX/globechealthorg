<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\FeeAutoOpen;
use App\Support\LmsTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Study material, read-only, inside the dashboards:
 *  - admin: every published learning course;
 *  - study centre: only the courses its own admitted students are in.
 * Students study through My Learning (LmsLearnController). Nobody else
 * (and no public page) can open the material.
 */
class StudyMaterialController extends Controller
{
    private const CENTRE_COL = [
        'institute' => 'institute_name', 'old_institute' => 'old_centre', '226_institute' => 'old_centre',
        'online' => 'applicant_institute', 'admin' => 'institute_name', 'old_admin' => 'old_centre', '226_admin' => 'old_centre',
    ];

    private function actor(): array
    {
        if (Auth::guard('admin')->check()) {
            return ['type' => 'admin', 'centre' => null];
        }
        $c = Auth::guard('center')->user();
        abort_unless($c, 403);

        return ['type' => 'center', 'centre' => trim((string) $c->institute_name)];
    }

    /** Course keys of the centre's admitted students (approved, with an enrollment no.). */
    public static function centreCourseKeys(string $centre): array
    {
        $keys = [];
        foreach (ExamModeService::SOURCES as $src => [$table, $enrollCol]) {
            $col = self::CENTRE_COL[$src] ?? null;
            if (!$col || !Schema::hasTable($table) || !Schema::hasColumn($table, $col)) {
                continue;
            }
            $courseCol = ExamModeService::COURSE_COLS[$src][0];
            $q = DB::table($table)->whereRaw("LOWER(TRIM($col)) = ?", [mb_strtolower($centre)])
                ->whereNotNull($enrollCol)->where($enrollCol, '!=', '')->where('status', 'approved')->distinct();
            foreach ($q->pluck($courseCol) as $course) {
                $keys[FeeAutoOpen::courseKey($course)] = true;
            }
        }

        return array_keys($keys);
    }

    private function courses(array $actor)
    {
        $all = DB::table('lms_courses')->where('status', 'published')->whereNull('institute_id')->orderBy('title')->get();
        if ($actor['type'] === 'admin') {
            return $all;
        }
        $keys = array_flip(self::centreCourseKeys($actor['centre']));

        return $all->filter(fn ($c) => isset($keys[FeeAutoOpen::courseKey($c->course_name)]))->values();
    }

    public function index()
    {
        $actor = $this->actor();
        $courses = $this->courses($actor);
        $ids = $courses->pluck('id');
        $counts = DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')->whereIn('m.lms_course_id', $ids)->where('l.is_published', true)
            ->groupBy('m.lms_course_id')->selectRaw('m.lms_course_id id, COUNT(*) lessons, SUM(l.material_id IS NOT NULL) material')->get()->keyBy('id');

        // Regional languages: only the admin decides what students may read, so
        // only the admin is shown how far the checking has got.
        $languages = $actor['type'] === 'admin' ? LmsTranslate::progress() : [];

        return view('lms.study.index', ['actor' => $actor, 'courses' => $courses, 'counts' => $counts, 'languages' => $languages]);
    }

    /** The lesson's material and the reader's name, after checking the admin / centre may open this course. */
    private function lessonFor(int $id, int $lessonId): array
    {
        $actor = $this->actor();
        abort_unless($this->courses($actor)->firstWhere('id', $id), 404);
        $reader = $actor['type'] === 'admin'
            ? 'Admin · ' . (Auth::guard('admin')->user()->name ?? 'Head office')
            : 'Centre · ' . $actor['centre'];

        return [LmsLearnController::materialOf(LmsLearnController::lessonOf($id, $lessonId)), $reader];
    }

    public function lecture(int $id, int $lessonId, string $kind)
    {
        return \App\Support\LmsMedia::stream($this->lessonFor($id, $lessonId)[0], $kind);
    }

    public function notesPdf(int $id, int $lessonId)
    {
        [$m, $reader] = $this->lessonFor($id, $lessonId);

        return \App\Support\LmsMedia::pdf($m, $reader);
    }

    public function course(Request $request, int $id, ?int $lessonId = null)
    {
        $actor = $this->actor();
        $course = $this->courses($actor)->firstWhere('id', $id);
        abort_unless($course, 404);
        $modules = DB::table('lms_modules')->where('lms_course_id', $id)->orderBy('position')->orderBy('id')->get();
        $lessons = LmsLearnController::visibleLessons($modules->pluck('id'))->filter(fn ($l) => in_array($l->type, ['text', 'video', 'link'], true))->values();
        $byModule = $lessons->groupBy('lms_module_id');
        $ordered = $modules->flatMap(fn ($m) => $byModule[$m->id] ?? collect())->values();
        abort_if($ordered->isEmpty(), 404);
        $current = $lessonId ? $ordered->firstWhere('id', $lessonId) : $ordered->first();
        abort_unless($current, 404);
        $i = $ordered->search(fn ($l) => $l->id === $current->id);

        // The admin sees every finished translation, checked or not, because the
        // admin is the one who checks them. A centre sees only what students see.
        $translations = $current->material_id
            ? LmsTranslate::available((int) $current->material_id, $actor['type'] !== 'admin')
            : [];
        $lang = (string) $request->query('lang', '');
        $translation = $translations[$lang] ?? null;

        return view('lms.study.course', ['actor' => $actor, 'course' => $course, 'modules' => $modules, 'byModule' => $byModule,
            'current' => $current, 'prev' => $ordered[$i - 1] ?? null, 'next' => $ordered[$i + 1] ?? null,
            'translations' => $translations, 'lang' => $translation ? $lang : '', 'translation' => $translation]);
    }

    /**
     * Publish a translation for students, or withdraw it. Admin only: a centre
     * may read the material but does not decide what the whole council shows.
     */
    public function translationPublish(Request $request, int $id, int $lessonId, string $lang)
    {
        abort_unless(Auth::guard('admin')->check(), 403);
        abort_unless(isset(LmsTranslate::LANGS[$lang]), 404);
        [$material] = $this->lessonFor($id, $lessonId);
        abort_unless($material, 404);

        $publish = $request->input('action') !== 'withdraw';
        // Publishing a translation that a newer translator is about to replace
        // would only have to be checked again, so it is refused.
        if ($publish && !LmsTranslate::isCurrent(LmsTranslate::row((int) $material->id, $lang))) {
            return back()->with('failed', 'This version was made by an older translator and is being replaced. Check the new one when it arrives.');
        }
        $by = 'Admin · ' . (Auth::guard('admin')->user()->name ?? 'Head office');
        if (!LmsTranslate::approve((int) $material->id, $lang, $by, $publish)) {
            return back()->with('failed', 'That translation has not been made yet.');
        }
        $name = LmsTranslate::LANGS[$lang];

        return back()->with('success', $publish
            ? "Published. Students of this course can now read this unit in $name."
            : "Withdrawn. Students no longer see the $name version of this unit.");
    }
}
