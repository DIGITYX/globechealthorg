<?php

namespace App\Http\Controllers;

use App\Support\LmsMaterials;
use Illuminate\Support\Facades\Cache;

/**
 * Public outline pages of the self-study material (for search engines and visitors):
 * subject, unit titles, learning goals, section headings and the programmes that include it.
 * The notes themselves, the PDF and the AI lectures stay locked: only admitted students
 * (My Learning), their centres and admin can open them.
 */
class StudyNotesController extends Controller
{
    public function index()
    {
        $subjects = LmsMaterials::subjects();
        abort_if($subjects->isEmpty(), 404);

        return view('study-notes.index', ['subjects' => $subjects]);
    }

    public function show(string $slug)
    {
        $subject = LmsMaterials::subjects()->get($slug);
        abort_unless($subject, 404);
        $units = $subject->units->map(fn ($u) => (object) [
            'title' => preg_replace('/:\s*Study Notes$/i', '', $u->title),
            'goals' => LmsMaterials::goals($u->body),
            'sections' => LmsMaterials::sections($u->body),
            'why' => self::why($u->body),
            'minutes' => max(5, (int) ceil($u->words / 130)),
        ]);

        return view('study-notes.show', ['subject' => $subject, 'units' => $units, 'programmes' => self::programmes($subject),
            'canonical' => route('study-notes.show', $slug)]);
    }

    /** The unit's "Why this matters" line (a short public preview). */
    private static function why(string $body): ?string
    {
        foreach (LmsMaterials::tokens($body) as $b) {
            if ($b[0] === 'key' && preg_match('/^\*{0,2}why this matters[^:]*:\*{0,2}\s*(.+)$/iu', $b[1], $m)) {
                return str_replace('**', '', $m[1]);
            }
        }

        return null;
    }

    /** Programmes (public programme pages) whose syllabus has this subject: [[id, name]]. */
    public static function programmes(object $subject): array
    {
        $keys = array_merge([$subject->key], $subject->also);

        return Cache::remember('study-notes-programmes:' . md5(implode('|', $keys)), now()->addHours(6), function () use ($keys) {
            if (!class_exists(\App\Models\Syllabus::class)) {
                return [];
            }
            $names = \App\Models\Syllabus::query()->get(['course', 'subject_name'])
                ->filter(fn ($s) => in_array(LmsMaterials::key((string) $s->subject_name), $keys, true))->pluck('course')->unique();

            return \App\Models\CreateCourse::whereIn('academic_course_name', $names)->orderBy('academic_course_name')->get(['id', 'academic_course_name'])
                ->map(fn ($c) => [$c->id, $c->academic_course_name])->all();
        });
    }

    /** subject key (and ALSO keys) => public outline URL, for links from the programme pages. */
    public static function linkMap(): array
    {
        return Cache::remember('study-notes-linkmap', now()->addHours(1), function () {
            $map = [];
            foreach (LmsMaterials::subjects() as $s) {
                foreach (array_merge([$s->key], $s->also) as $k) {
                    $map[$k] = route('study-notes.show', $s->slug);
                }
            }

            return $map;
        });
    }
}
