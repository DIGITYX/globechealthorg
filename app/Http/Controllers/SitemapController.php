<?php

namespace App\Http\Controllers;

use App\Models\BlogsContent;
use App\Models\CourseContent;
use App\Models\CreateDepartment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/**
 * /sitemap.xml for search engines: every public page, plus one entry per
 * course, blog post and department. Rebuilt at most every 6 hours.
 */
class SitemapController extends Controller
{
    /** URI prefixes/words that are never public pages (panels, logins, JSON endpoints, forms' result steps). */
    private const SKIP = '#^(_|api|sanctum|storage|up$|sitemap|robots|admin|institute|center|student-portal|studentmarksheet|studentcertificate|login-verify|track-visitor|landing|online-payment|online-admission/|enrollment-verification/|employer-registration/|staff|exam-manage|exam-evaluate|exam-invigilate|class-manage|lms-manage|learn|erp|my-fees|portal-activation|online-exam/|exam-form/print|panel/|notifications|support$|support-desk|ai$|wa/|attendance-scan|fellowship/apply/done|google-reviews|study-notes|study-material|manifest\.webmanifest|sw\.js|offline$)|login|logout|verify-|fetch|download|export|generate|delete|status#';

    public function index()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHours(6), function () {
            $urls = [];

            foreach (Route::getRoutes() as $route) {
                $uri = $route->uri();
                $name = (string) $route->getName();
                $middleware = implode(',', $route->gatherMiddleware());

                if (!in_array('GET', $route->methods(), true)
                    || str_contains($uri, '{')
                    || str_contains($middleware, 'auth')
                    || str_contains($middleware, 'Middleware\Ensure')   // staff / exam / class panels
                    || str_starts_with($name, 'fetch')
                    || preg_match(self::SKIP, $uri)) {
                    continue;
                }

                $urls[] = ['loc' => url($uri), 'priority' => $uri === '/' ? '1.0' : '0.6'];
            }

            // Only cards the site actually shows — a card hidden in the admin
            // panel should not be advertised to search engines.
            foreach (CourseContent::listed()->pluck('id') as $id) {
                $urls[] = ['loc' => route('course-detail', $id), 'priority' => '0.8'];
            }
            foreach (\App\Models\CreateCourse::get(['id', 'academic_course_name']) as $course) {
                $urls[] = ['loc' => route('programme-detail', [$course->id, \Illuminate\Support\Str::slug($course->academic_course_name) ?: 'course']), 'priority' => '0.8'];
            }
            foreach (CreateDepartment::pluck('academic_department_name') as $department) {
                $urls[] = ['loc' => route('department-courses', $department), 'priority' => '0.8'];
            }
            foreach (BlogsContent::pluck('id') as $id) {
                $urls[] = ['loc' => route('blog-detail', $id), 'priority' => '0.5'];
            }
            // Study notes: public outline pages only (and only where there is material).
            $notes = \App\Support\LmsMaterials::subjects();
            if ($notes->isNotEmpty()) {
                $urls[] = ['loc' => route('study-notes'), 'priority' => '0.7'];
            }
            foreach ($notes as $s) {
                $urls[] = ['loc' => route('study-notes.show', $s->slug), 'priority' => '0.7'];
            }

            $urls = collect($urls)->unique('loc')->values();

            $body = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($urls as $u) {
                $body .= '  <url><loc>' . e($u['loc']) . '</loc><priority>' . $u['priority'] . '</priority></url>' . "\n";
            }

            return $body . '</urlset>' . "\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
