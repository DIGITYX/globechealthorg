<?php

namespace App\Http\Controllers;

use App\Models\BlogsContent;
use App\Models\TestimonialContent;
use App\Models\CampusContents;
use App\Models\CourseContent;
use App\Models\CreateCourse;
use App\Models\CreateDepartment;
use App\Models\LandingContents;
use App\Models\MemberContent;
use App\Models\NoticeContent;
use App\Models\PlacementpartnerContent;
use App\Models\StudentPersonalDetails;
use App\Models\LandingStatistic;
use App\Models\AddInstitute;
use App\Models\YoutubeContent;
use App\Models\LatestNews;
use App\Models\CareerPathContent;
use App\Models\AhaEdgeContent;
use App\Models\VisitorLog;
use App\Models\ContactMessage;
use App\Models\CareerJob;
use App\Models\CareerApplication;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $socialComponents = [];
        CampusContents::chunk(6, function ($chunk) use (&$socialComponents) {
            foreach ($chunk as $socialComponent) {
                $socialComponents[] = $socialComponent;
            }
        });
        $landingCourses = CourseContent::orderBy("id", "desc")->take(4)->get();
        $totalCourses = CourseContent::count();
        $landingVideos = YoutubeContent::orderBy("id", "desc")->get();
        $landingTraingpartner = [];
        PlacementpartnerContent::chunk(8, function ($chunk) use (
            &$landingTraingpartner,
        ) {
            foreach ($chunk as $partner) {
                $landingTraingpartner[] = $partner;
            }
        });
        $totalPartners = PlacementpartnerContent::count();
        $landingmember = MemberContent::all();
        $landingblogs = BlogsContent::orderBy("id", "desc")->take(3)->get();
        $totalBlogs = BlogsContent::count();
        $landingTestimonials = TestimonialContent::orderBy("id", "desc")->get();
        $ahaEdgeItems = AhaEdgeContent::where("is_visible", true)->orderBy("id", "asc")->take(5)->get();
        $landingContent = \App\Models\LandingContents::first();
        $ahaEdgeImage = $landingContent ? $landingContent->aha_edge_image : null;
        $landingblogs->each(function ($singleblog) {
            $plainText = strip_tags($singleblog->blog_content);
            $words = str_word_count($plainText, 1);
            $singleblog->truncated_text =
                count($words) > 25
                    ? implode(" ", array_slice($words, 0, 25)) . "..."
                    : $plainText;
        });

        // Stats counters
        $statsRows = LandingStatistic::all()->keyBy('stat_key');
        $dynamicCounts = [
            'courses' => CreateCourse::count(),
            'students' => StudentPersonalDetails::count(),
            'placements' => PlacementpartnerContent::count(),
            'members' => MemberContent::count(),
            'study_centers' => AddInstitute::count(),
        ];
        $statsCourses = $statsRows->has('courses') ? ($statsRows['courses']->use_dynamic ? $dynamicCounts['courses'] : $statsRows['courses']->stat_value) : $dynamicCounts['courses'];
        $statsStudents = $statsRows->has('students') ? ($statsRows['students']->use_dynamic ? $dynamicCounts['students'] : $statsRows['students']->stat_value) : $dynamicCounts['students'];
        $statsPlacements = $statsRows->has('placements') ? ($statsRows['placements']->use_dynamic ? $dynamicCounts['placements'] : $statsRows['placements']->stat_value) : $dynamicCounts['placements'];
        $statsMembers = $statsRows->has('members') ? ($statsRows['members']->use_dynamic ? $dynamicCounts['members'] : $statsRows['members']->stat_value) : $dynamicCounts['members'];
        $statsCenters = $statsRows->has('study_centers') ? ($statsRows['study_centers']->use_dynamic ? $dynamicCounts['study_centers'] : $statsRows['study_centers']->stat_value) : $dynamicCounts['study_centers'];

        // Unique visitors count (respects the static/dynamic toggle, like every other stat)
        $visitorStat = $statsRows->get('unique_visitors');
        $uniqueVisitors = $visitorStat
            ? ($visitorStat->use_dynamic ? VisitorLog::count() : $visitorStat->stat_value)
            : VisitorLog::count();

        return view(
            "index",
            compact(
                "socialComponents",
                "landingCourses",
                "totalCourses",
                "landingVideos",
                "landingTraingpartner",
                "totalPartners",
                "landingmember",
                "landingblogs",
                "totalBlogs",
                "landingTestimonials",
                "ahaEdgeItems",
                "ahaEdgeImage",
                "statsCourses",
                "statsStudents",
                "statsPlacements",
                "statsMembers",
                "statsCenters",
                "uniqueVisitors",
            ),
        );
    }

    public function LandingComponent()
    {
        $landingComponent = LandingContents::first();
        return response()->json($landingComponent ? [$landingComponent] : []);
    }

    public function LandingNotice()
    {
        $landingNotice = NoticeContent::orderBy('created_at', 'desc')->get()->map(function ($notice) {
            $notice->is_new = $notice->new_until && \Carbon\Carbon::parse($notice->new_until)->gte(now()->startOfDay());
            return $notice;
        });
        return response()->json($landingNotice);
    }

    public function LandingLatestNews()
    {
        $latestNews = LatestNews::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($news) {
                $news->is_new = $news->is_new;
                return $news;
            });
        return response()->json($latestNews);
    }

    public function BlogsListing()
    {
        $blogs = BlogsContent::orderBy("id", "desc")->get();
        $blogs->each(function ($singleblog) {
            $plainText = strip_tags($singleblog->blog_content);
            $words = str_word_count($plainText, 1);
            $singleblog->truncated_text =
                count($words) > 40
                    ? implode(" ", array_slice($words, 0, 40)) . "..."
                    : $plainText;
        });
        return view('all-blogs', compact('blogs'));
    }

    public function BlogDetail($id)
    {
        $blog = BlogsContent::findOrFail($id);
        $relatedBlogs = BlogsContent::where('id', '!=', $id)
            ->orderBy("id", "desc")
            ->take(3)
            ->get();
        return view('blog-detail', compact('blog', 'relatedBlogs'));
    }

    public function AllCourses()
    {
        $courses = CourseContent::orderBy("id", "desc")->get();
        return view('all-courses', compact('courses'));
    }

    /**
     * Public "department courses" page — opened from the navbar Academics →
     * department links. Shows every course of one department in the same
     * table layout as the admin Academics → View Course screen (sl. no.,
     * course name, short name, eligibility, duration, duration hours,
     * sem/year, count, total fees) with an Apply Now action per row and a
     * course-duration filter on top. Courses are ordered by duration like
     * the admin screen (1 Month → 3 Months → …).
     */
    public function DepartmentCourses(string $department)
    {
        // Laravel already URL-decodes route parameters — use as-is.
        $departmentName = $department;
        $departmentRow = CreateDepartment::where('academic_department_name', $departmentName)->firstOrFail();

        $query = CreateCourse::where('department', $departmentName);

        // Optional course-duration filter (?duration=3%20Months).
        $duration = trim((string) request()->query('duration', ''));
        if ($duration !== '') {
            $query->where('choose_duration', $duration);
        }

        // Same duration-aware ordering as the admin view-course screen:
        // 1 Month → 3 Months → 6 Months → 1 Year → 2 Years …
        $courses = $query->orderByRaw(
            "CASE " .
            "WHEN choose_duration LIKE '%year%' AND choose_duration LIKE '%month%' " .
            "  THEN CAST(choose_duration AS UNSIGNED) * 12 + CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(choose_duration, ' ', -2), ' ', 1) AS UNSIGNED) " .
            "WHEN choose_duration LIKE '%year%' " .
            "  THEN CAST(choose_duration AS UNSIGNED) * 12 " .
            "WHEN choose_duration LIKE '%month%' " .
            "  THEN CAST(choose_duration AS UNSIGNED) " .
            "ELSE 999999 END ASC"
        )->orderBy('academic_course_name')->get();

        // Filter dropdown options — every duration offered in this department.
        $durations = CreateCourse::where('department', $departmentName)
            ->select('choose_duration')->distinct()->orderByRaw(
                "CASE " .
                "WHEN choose_duration LIKE '%year%' AND choose_duration LIKE '%month%' " .
                "  THEN CAST(choose_duration AS UNSIGNED) * 12 + CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(choose_duration, ' ', -2), ' ', 1) AS UNSIGNED) " .
                "WHEN choose_duration LIKE '%year%' " .
                "  THEN CAST(choose_duration AS UNSIGNED) * 12 " .
                "WHEN choose_duration LIKE '%month%' " .
                "  THEN CAST(choose_duration AS UNSIGNED) " .
                "ELSE 999999 END ASC"
            )->pluck('choose_duration');

        return view('department-courses', compact('departmentRow', 'courses', 'durations', 'duration'));
    }

    public function AllPartners()
    {
        $partners = PlacementpartnerContent::orderBy("id", "desc")->get();
        return view('all-partners', compact('partners'));
    }

    /**
     * Contact Us page.
     *
     * Everything it shows comes from Admin Info (Home menu → Admin Info):
     * address, phone, email, website, social links, the per-day office hours
     * and the FAQ list. Whether the office reads as open is decided on the
     * office's own clock (IST), not by the visitor's device.
     */
    public function ContactUs()
    {
        $info = \App\Models\AdminInfo::first();

        return view('contact-us', [
            'info' => $info,
            'days' => \App\Models\AdminInfo::OFFICE_DAYS,
            'schedule' => $info ? $info->officeSchedule() : array_fill_keys(\App\Models\AdminInfo::OFFICE_DAYS, null),
            'openNow' => $info ? $info->openNow() : ['day' => null, 'slot' => null, 'is_open' => false, 'closes_at' => null],
            'faqs' => $info ? $info->faqList() : [],
            'socials' => $info ? $info->socialLinks() : [],
        ]);
    }

    /**
     * Careers page. Openings are posted from the admin panel
     * (Home → Careers) and only the published ones are sent to the page.
     */
    public function Careers()
    {
        $jobs = CareerJob::published()->get()->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'org' => $job->organization,
                'own' => $job->is_own,
                'loc' => $job->location ?: '—',
                'type' => $job->job_type ?: '—',
                'exp' => $job->experience ?: '—',
                'sal' => $job->salary ?: '—',
                'days' => (int) ($job->posted_at ? $job->posted_at->diffInDays(now()) : 0),
                'desc' => $job->description ?: '',
                'req' => $job->requirements ?: [],
                'res' => $job->responsibilities ?: [],
            ];
        })->values();

        return view('careers', ['jobs' => $jobs]);
    }

    /**
     * Store an application submitted from the Careers page (a specific
     * opening, or the general application). Resume goes to
     * storage/app/public/career-resumes and is read from the admin panel
     * under Home → Career Applications.
     */
    public function StoreCareerApplication(Request $request)
    {
        $data = $request->validate([
            'job_id' => 'nullable|integer',
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'string', 'regex:/^(\+?91[\s\-]?)?[6-9]\d{9}$/'],
            'experience' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:400',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid 10-digit mobile number.',
            'experience.max' => 'Experience must be under 100 characters.',
            'note.max' => 'The note must be 400 characters or fewer.',
            'resume.required' => 'Please upload your resume.',
            'resume.file' => 'The resume could not be uploaded. Please try again.',
            'resume.mimes' => 'Only PDF, DOC or DOCX files are allowed.',
            'resume.max' => 'The resume must not be larger than 2 MB.',
        ]);

        // The posted job title is never trusted: resolve the opening from the
        // DB, and treat id 0 / empty as the general application.
        $jobId = (int) ($data['job_id'] ?? 0);
        $job = $jobId > 0 ? CareerJob::find($jobId) : null;

        if ($jobId > 0 && !$job) {
            return response()->json([
                'status' => 'error',
                'message' => 'This opening is no longer available. Please pick another role.',
                'errors' => ['job_id' => ['This opening is no longer available. Please pick another role.']],
            ], 422);
        }

        $file = $request->file('resume');
        $path = $file->store('career-resumes', 'public');

        $application = CareerApplication::create([
            'career_job_id' => $job?->id,
            'job_title' => $job?->title ?? 'General Application',
            'organization' => $job?->organization,
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'phone' => trim($data['phone']),
            'experience' => trim((string) ($data['experience'] ?? '')) ?: null,
            'note' => trim((string) ($data['note'] ?? '')) ?: null,
            'resume_path' => $path,
            'resume_name' => basename($file->getClientOriginalName()),
            'is_read' => false,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you, ' . explode(' ', trim($data['name']))[0]
                . '. Your application for "' . $application->job_title . '" has been received.',
            'id' => $application->id,
        ]);
    }

    /**
     * Store a message sent from the Contact Us form. The admin reads these
     * under Home → Contact Messages in the admin panel.
     */
    public function StoreContactMessage(Request $request)
    {
        $data = $request->validate([
            'topic' => 'nullable|string|max:50',
            'name' => 'required|string|min:2|max:100',
            'phone' => ['required', 'string', 'regex:/^(\+?91[\s\-]?)?[6-9]\d{9}$/'],
            'email' => 'required|email|max:150',
            'message' => 'required|string|min:5|max:500',
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Please enter your full name.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid 10-digit mobile number.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please write a short message.',
            'message.min' => 'Please write a short message.',
            'message.max' => 'The message must be 500 characters or fewer.',
        ]);

        $topic = trim((string) ($data['topic'] ?? ''));
        if (!in_array($topic, ContactMessage::TOPICS, true)) {
            $topic = 'Other';
        }

        $contactMessage = ContactMessage::create([
            'topic' => $topic,
            'name' => trim($data['name']),
            'phone' => trim($data['phone']),
            'email' => trim($data['email']),
            'message' => trim($data['message']),
            'is_read' => false,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you! Your message has been received. Our team will contact you shortly.',
            'id' => $contactMessage->id,
        ]);
    }

    public function CourseDetail($id)
    {
        $course = CourseContent::findOrFail($id);
        return view('course-detail', compact('course'));
    }

    public function CareerPaths()
    {
        $careerPaths = CareerPathContent::where("is_visible", true)
            ->orderBy("id", "asc")
            ->take(10)
            ->get();
        return response()->json($careerPaths);
    }

    public function CareerPathDetail($id)
    {
        $careerPath = CareerPathContent::findOrFail($id);
        // Return JSON when requested via AJAX (for modal), otherwise return the view
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json($careerPath);
        }
        return view('career-path-detail', compact('careerPath'));
    }

    public function AhaEdgePaths()
    {
        $ahaEdgePaths = AhaEdgeContent::where("is_visible", true)
            ->orderBy("id", "asc")
            ->take(10)
            ->get();
        return response()->json($ahaEdgePaths);
    }

    public function AhaEdgePathDetail($id)
    {
        $ahaEdge = AhaEdgeContent::findOrFail($id);
        // Return JSON when requested via AJAX (for modal), otherwise return the view
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json($ahaEdge);
        }
        return view('aha-edge-detail', compact('ahaEdge'));
    }

    /**
     * Track a unique visitor using cookie-based approach.
     * Called from the landing page via AJAX when no gahsc_visitor cookie exists.
     */
    public function TrackVisitor()
    {
        $ipHash = hash('sha256', request()->ip() ?? 'unknown');

        // DB-level uniqueness: log a given IP at most once per day, so the
        // count is a true unique-visitor count even if the cookie is cleared.
        $alreadyLogged = VisitorLog::where('ip_hash', $ipHash)
            ->whereDate('visited_at', now()->toDateString())
            ->exists();

        if (! $alreadyLogged) {
            VisitorLog::create([
                'ip_hash' => $ipHash,
                'user_agent' => request()->userAgent(),
                'visited_at' => now(),
            ]);
        }

        // Return the value that should actually be displayed, honouring the
        // static/dynamic toggle. The manual stat_value is never auto-mutated
        // here, so a static number stays exactly what the admin set.
        $stat = \App\Models\LandingStatistic::firstOrCreate(
            ['stat_key' => 'unique_visitors'],
            ['stat_value' => 0, 'use_dynamic' => true]
        );
        $count = $stat->use_dynamic ? VisitorLog::count() : $stat->stat_value;

        return response()->json([
            'status' => 'success',
            'count' => $count,
        ]);
    }
}
