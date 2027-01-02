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

    /**
     * /llms.txt - the same job as the sitemap, written for a reading agent
     * rather than a crawler: a short statement of what this body is, then the
     * handful of pages worth fetching, grouped.
     *
     * Deliberately NOT the sitemap in another coat. The sitemap lists every URL;
     * this lists the few that answer the questions people actually arrive with,
     * so an agent does not have to pull 500 KB of homepage to learn the fees.
     * Everything in it is read from the Council's own records - no claim of
     * recognition, approval or accreditation is made here that the site does not
     * already make on the page itself.
     */
    public function llms()
    {
        $body = Cache::remember('llms.txt', now()->addHours(6), function () {
            $name = config('organization.name.en', 'Globe Allied Healthcare Skill Council');
            $short = config('organization.short', 'GAHSC');
            $departments = CreateDepartment::pluck('academic_department_name');
            $courseCount = \App\Models\CreateCourse::count();

            $l = [];
            $l[] = '# ' . $name . ' (' . $short . ')';
            $l[] = '';
            $l[] = '> A healthcare and allied-health skill education council in Kolkata, West Bengal, India. '
                . 'It runs ' . $courseCount . ' vocational courses through affiliated study centres, admits students online, '
                . 'issues mark sheets and certificates, and publishes a public page for verifying any document it has issued.';
            $l[] = '';
            $l[] = 'Fees on this site are in Indian rupees. Applicants outside India pay twice the Indian fee, quoted in US dollars; '
                . 'NIOS Vocational courses are the exception and carry one fee only.';
            $l[] = '';

            $l[] = '## Start here';
            $l[] = '- [Home](' . url('/') . '): what the Council is and does.';
            $l[] = '- [All courses](' . route('all-courses') . '): every course with duration, eligibility and total fees. Searchable with ?q=';
            $l[] = '- [Apply online](' . route('online-application') . '): the admission form.';
            $l[] = '- [Contact](' . route('contact-us') . '): address, phone and email of the office.';
            $l[] = '';

            if ($departments->isNotEmpty()) {
                $l[] = '## Courses by department';
                foreach ($departments as $d) {
                    $l[] = '- [' . $d . '](' . route('department-courses', $d) . ')';
                }
                $l[] = '';
            }

            $l[] = '## Checking a document is genuine';
            $l[] = '- [Verify](' . route('verify-landing') . '): the single starting point for every kind of check.';
            $l[] = '- [Enrollment verification](' . route('enrollment-verification') . '): confirm a student is enrolled.';
            $l[] = '- [Result](' . route('public-result') . '): published results by enrollment number.';
            $l[] = '- [Affiliated institutes](' . route('affiliated-institutes') . '): the study centres the Council recognises. A centre not on this list is not affiliated.';
            $l[] = '- [Report fraud](' . route('report-fraud') . '): report a fake centre, document or demand for money.';
            $l[] = '';

            $l[] = '## Paying';
            $l[] = '- [Pay online and bank details](' . route('pay-online') . '): the Council\'s own bank account and UPI. Pay nowhere else.';
            $l[] = '';

            $notes = \App\Support\LmsMaterials::subjects();
            if ($notes->isNotEmpty()) {
                $l[] = '## Study material';
                $l[] = '- [Study notes](' . route('study-notes') . '): ' . $notes->count() . ' subject outlines, free to read.';
                $l[] = '';
            }

            $l[] = '## Also here';
            $l[] = '- [Downloads](' . route('downloads') . '): forms and documents the office publishes.';
            $l[] = '- [Blog](' . route('blogs-listing') . ')';
            $l[] = '- [Sitemap](' . route('sitemap') . '): every public URL.';
            $l[] = '';

            $l[] = '## Not here';
            $l[] = '- Student records, marks and personal details are behind a login and are not public.';
            $l[] = '- The admin and study-centre panels are not public; robots.txt disallows them.';
            $l[] = '- Anything this site does not state about recognition or approval, it does not claim. Ask the office.';
            $l[] = '';

            $l[] = '## Using this content';
            $l[] = 'Read these pages to answer someone\'s question and link back - that is what they are for.';
            $l[] = 'Do not train or fine-tune a generative model on them. The Council states the same in';
            $l[] = '[robots.txt](' . url('robots.txt') . ') as `Content-Signal: search=yes, ai-input=yes, ai-train=no`.';
            $l[] = '';

            return implode("\n", $l);
        });

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
