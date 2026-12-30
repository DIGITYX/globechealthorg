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
use App\Models\EmployerRegistration;
use App\Models\MembershipContent;
use App\Models\MembershipSubmission;
use App\Services\StudentTotalsService;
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
        // The same order as /courses: NIOS first, then WBSCT&VE&SD, then by how
        // many students actually took the course. Newest-first showed whichever
        // four posters happened to be imported last.
        $landingCourses = CourseContent::listed()->with('academicCourse')->take(4)->get();
        $totalCourses = CourseContent::where('is_visible', true)->count();
        $landingVideos = collect();   // old field, kept for views that still read it
        $landingStories = \App\Support\YoutubeChannel::stories(12);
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
        // An uploaded image that is no longer on disk would leave an empty card: use the default picture.
        if ($ahaEdgeImage && !\Illuminate\Support\Facades\Storage::disk('public')->exists($ahaEdgeImage)) {
            $ahaEdgeImage = null;
        }
        $landingblogs->each(function ($singleblog) {
            $plainText = strip_tags($singleblog->blog_content);
            $words = str_word_count($plainText, 1);
            $singleblog->truncated_text =
                count($words) > 25
                    ? implode(" ", array_slice($words, 0, 25)) . "..."
                    : $plainText;
        });

        // Stats counters — one shared source with the admin panel's Landing
        // Statistics table and the Infographics & Reports page, so the same
        // stat can never show two different numbers.
        $stats = \App\Support\LandingStats::values();
        $statsCourses = $stats['courses'];
        $statsStudents = $stats['students'];
        $statsPlacements = $stats['placements'];
        $statsMembers = $stats['members'];
        $statsCenters = $stats['study_centers'];
        $uniqueVisitors = $stats['unique_visitors'];

        return view(
            "index",
            compact(
                "socialComponents",
                "landingCourses",
                "totalCourses",
                "landingVideos",
                "landingStories",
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
        if (!$landingComponent) {
            return response()->json([]);
        }

        // A still from the hero video, so a phone can show the hero without
        // fetching megabytes of video first. Null when no poster has been made:
        // the page then simply has no poster rather than a broken request.
        $poster = null;
        if ($landingComponent->landing_videofile) {
            $candidate = preg_replace('/\.[^.]+$/', '', $landingComponent->landing_videofile) . '-poster.jpg';
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($candidate)) {
                $poster = $candidate;
            }
        }
        $landingComponent->landing_poster = $poster;

        return response()->json([$landingComponent]);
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

    /**
     * All Courses — the public course catalogue.
     *
     * This page used to show only the handful of hand-picked "trending" cards
     * in course_contents, while the real catalogue (create_courses, ~190
     * courses) could be reached one department at a time from the navbar and
     * could not be searched at all. The trending cards are still shown, as a
     * Featured strip, and every course is now listed under them with:
     *   q          — keyword over course name, short name and department
     *   department — only departments that actually have a course
     *   duration   — the duration/level facet the department pages already use
     *
     * No visibility rule is invented here: the navbar lists every department,
     * so the catalogue does too.
     */
    public function AllCourses(Request $request)
    {
        // Trending cards: only the ones the office has left visible, in the
        // order it set. with() keeps one query for the duration badges.
        $featured = CourseContent::listed()->with('academicCourse')->get();

        $q = trim((string) $request->query('q'));
        $department = trim((string) $request->query('department'));
        $duration = trim((string) $request->query('duration'));

        // Options come from the courses themselves, so a filter can never
        // offer a choice that returns nothing.
        $departments = CreateCourse::query()
            ->whereNotNull('department')
            ->where('department', '<>', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        if ($department !== '' && !$departments->contains($department)) {
            $department = '';
        }

        $durations = CreateCourse::durationFacets($department !== '' ? $department : null);

        if ($duration !== '' && !$durations->contains($duration)) {
            $duration = '';
        }

        $query = CreateCourse::query();

        if ($department !== '') {
            $query->where('department', $department);
        }

        if ($duration !== '') {
            $query->onlyFacet($duration);
        }

        if ($q !== '') {
            // escape % and _ so a typed wildcard stays a literal character
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(function ($inner) use ($like) {
                foreach (['academic_course_name', 'academic_course_short_name', 'department', 'choose_eligibility'] as $column) {
                    $inner->orWhere($column, 'like', $like);
                }
            });
        }

        $courses = $query->orderByDuration()->get();
        $totalCourses = CreateCourse::count();

        return view('all-courses', compact(
            'featured',
            'courses',
            'departments',
            'durations',
            'q',
            'department',
            'duration',
            'totalCourses'
        ));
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
            // Courses with a level are listed (and filtered) by that level.
            $query->onlyFacet($duration);
        }

        // Same duration-aware ordering as the admin view-course screen:
        // 1 Month → 3 Months → 6 Months → 1 Year → 2 Years …
        $courses = $query->orderByDuration()->get();

        // Filter dropdown options — every duration offered in this department.
        $durations = CreateCourse::durationFacets($departmentName);

        return view('department-courses', compact('departmentRow', 'courses', 'durations', 'duration'));
    }

    /** Popular Stories: every video from the council's YouTube channel. */
    public function videos()
    {
        return view('videos', ['stories' => \App\Support\YoutubeChannel::stories()]);
    }

    public function AllPartners()
    {
        $partners = PlacementpartnerContent::orderBy("id", "desc")->get();
        return view('all-partners', compact('partners'));
    }

    /**
     * Affiliated Institutes — the public centre locator.
     *
     * Replaces the navbar's dead "affiliated institutes" placeholder. Filters
     * in three ways, all optional and combinable:
     *   state    — only states that actually have a listed centre are offered,
     *              so the dropdown can never promise an empty result
     *   district — districts recorded inside the chosen state
     *   q        — free text over name, centre code, city, district, state, PIN
     *              and the free-text address, so the search still works for
     *              centres whose structured columns the office has not filled
     *              in yet
     *
     * Only `institute_status = 'active'` centres are listed, and only the
     * fields a prospective student needs: name, centre code, place, address,
     * phone, logo. Nothing about the head of the institute (name, photo,
     * Aadhaar, PAN) goes anywhere near this page, and neither does the
     * institute's login email.
     */
    public function AffiliatedInstitutes(Request $request)
    {
        $listed = \App\Models\AddInstitute::query()->publiclyListed();

        // Dropdown options come from the listed centres themselves.
        $states = (clone $listed)
            ->whereNotNull('institute_state')
            ->where('institute_state', '<>', '')
            ->distinct()
            ->orderBy('institute_state')
            ->pluck('institute_state')
            ->all();

        $state = \App\Support\IndiaGeo::normaliseState($request->query('state'));
        $district = trim((string) $request->query('district'));
        $q = trim((string) $request->query('q'));

        // A state that has no listed centre is treated as "not chosen" rather
        // than returning an empty page for a value the dropdown never offered.
        if ($state !== null && !in_array($state, $states, true)) {
            $state = null;
        }

        $districts = [];
        if ($state !== null) {
            $districts = (clone $listed)
                ->where('institute_state', $state)
                ->whereNotNull('institute_district')
                ->where('institute_district', '<>', '')
                ->distinct()
                ->orderBy('institute_district')
                ->pluck('institute_district')
                ->all();

            if ($district !== '' && !in_array($district, $districts, true)) {
                $district = '';
            }
        } else {
            $district = '';
        }

        $query = (clone $listed);

        if ($state !== null) {
            $query->where('institute_state', $state);
        }

        if ($district !== '') {
            $query->where('institute_district', $district);
        }

        if ($q !== '') {
            // escapeLike keeps a typed % or _ from turning into a wildcard.
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(function ($inner) use ($like) {
                foreach ([
                    'institute_name',
                    'institute_code',
                    'institute_city',
                    'institute_district',
                    'institute_state',
                    'institute_pin',
                    'institute_address',
                ] as $column) {
                    $inner->orWhere($column, 'like', $like);
                }
            });
        }

        $institutes = $query
            ->orderBy('institute_state')
            ->orderBy('institute_district')
            ->orderBy('institute_name')
            ->get([
                'id',
                'institute_name',
                'institute_code',
                'institute_logo',
                'institute_phone',
                'institute_address',
                'institute_state',
                'institute_district',
                'institute_city',
                'institute_pin',
                // Shown on the card: a prospective student can see the centre
                // is affiliated now and until when.
                'institute_date',
                'institute_end_date',
            ]);

        $totalListed = (clone $listed)->count();

        return view('affiliated-institutes', compact(
            'institutes',
            'states',
            'districts',
            'state',
            'district',
            'q',
            'totalListed'
        ));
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
     * Placement → Employer Registration page.
     *
     * Every section of this page is admin-editable. The static text that
     * shipped with the design lives in EmployerRegistrationContent, and the
     * admin panel saves overrides into the shared AboutUsContent table under
     * page = 'employer-registration'. `$content` is the saved-over-defaults
     * view of those sections, so the page renders exactly as before until
     * something is edited.
     */
    public function EmployerRegistration()
    {
        return view('employer-registration', [
            'content' => \App\Models\EmployerRegistrationContent::content(),
            // Contact tiles are not page content: they use Home → Admin Info,
            // the same source as the public Contact Us page.
            'adminInfo' => \App\Models\AdminInfo::first(),
        ]);
    }

    /**
     * Status check for "Your Progress": the employer enters the application
     * number they received and sees the current state of the review.
     * Only the fields in statusPayload() are exposed — no contact details.
     */
    public function EmployerRegistrationStatus(Request $request)
    {
        $data = $request->validate([
            'reference' => 'required|string|max:40',
        ], [
            'reference.required' => 'Please enter your application number.',
        ]);

        $registration = EmployerRegistration::where(
            'reference',
            strtoupper(trim($data['reference']))
        )->first();

        if (!$registration) {
            return response()->json([
                'status' => 'error',
                'message' => 'No application found for this number. Please check it and try again.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $registration->statusPayload(),
        ]);
    }

    /**
     * Store a "Register Your Organisation" submission from the Employer
     * Registration page. The admin reads these under Home → Register Your
     * Organisation in the admin panel; the organisation proof (optional)
     * goes to storage/app/public/employer-documents.
     */
    public function StoreEmployerRegistration(Request $request)
    {
        $collab = array_values(array_intersect(
            EmployerRegistration::COLLAB_AREAS,
            (array) $request->input('collab', [])
        ));
        $wantsInternship = in_array('Internship', $collab, true);

        $data = $request->validate([
            'org_name' => 'required|string|min:2|max:200',
            'org_type' => 'required|string|in:' . implode(',', EmployerRegistration::ORG_TYPES),
            'sector' => 'required|string|max:150',
            'intl' => 'nullable|string|in:Yes,No',
            'address' => 'required|string|max:1000',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'pin' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'org_doc' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'contact_name' => 'required|string|min:2|max:150',
            'designation' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'string', 'regex:/^[+\d][\d\s()\-]{7,16}$/'],
            'alt_phone' => ['nullable', 'string', 'regex:/^[+\d][\d\s()\-]{7,16}$/'],
            'alt_email' => 'nullable|email|max:150',
            'collab' => 'required|array|min:1',
            'collab.*' => 'string|in:' . implode(',', EmployerRegistration::COLLAB_AREAS),
            'collab_other' => 'nullable|string|max:255',
            'jobs' => 'nullable|string|max:20000',
            'job_note' => 'nullable|string|max:4000',
            'int_area' => $wantsInternship ? 'required|string|max:150' : 'nullable|string|max:150',
            'int_dur' => $wantsInternship ? 'required|string|max:100' : 'nullable|string|max:100',
            'int_elig' => 'nullable|string|max:200',
            'int_num' => 'nullable|integer|min:1|max:100000',
            'int_loc' => 'nullable|string|max:150',
            'int_sup' => 'nullable|string|max:200',
            'skills_req' => 'nullable|string|max:4000',
            'remarks' => 'nullable|string|max:4000',
            // The form's consent checkboxes post "Yes" when ticked.
            'dc1' => 'required|in:Yes',
            'dc2' => 'required|in:Yes',
            'dc3' => 'required|in:Yes',
            'dc4' => 'required|in:Yes',
            'dc5' => 'required|in:Yes',
        ], [
            'org_name.required' => 'Please enter your organisation name.',
            'org_type.required' => 'Please choose the organisation type.',
            'org_type.in' => 'Please choose an organisation type from the list.',
            'sector.required' => 'Please enter your industry or sector.',
            'address.required' => 'Please enter the registered / business address.',
            'city.required' => 'Please enter the city.',
            'state.required' => 'Please enter the state.',
            'country.required' => 'Please enter the country.',
            'website.url' => 'Please enter a full website URL starting with http(s)://.',
            'org_doc.mimes' => 'The organisation proof must be a PDF, DOC, DOCX or image file.',
            'org_doc.max' => 'The organisation proof must not be larger than 5 MB.',
            'contact_name.required' => 'Please enter the contact person\'s name.',
            'designation.required' => 'Please enter the designation.',
            'email.required' => 'Please enter the official email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter the contact number.',
            'phone.regex' => 'Please enter a valid contact number.',
            'alt_phone.regex' => 'Please enter a valid alternate number.',
            'alt_email.email' => 'Please enter a valid alternate email address.',
            'collab.required' => 'Please select at least one area of collaboration.',
            'collab.*.in' => 'Please choose collaboration areas from the list.',
            'int_area.required' => 'Please enter the internship area.',
            'int_dur.required' => 'Please enter the internship duration.',
            'dc1.required' => 'Please confirm that the organisational information is accurate.',
            'dc2.required' => ('Please authorise ' . org_short('GAHSC') . ' to review and verify the information.'),
            'dc3.required' => 'Please confirm that opportunities shared will be genuine.',
            'dc4.required' => 'Please accept the candidate information and privacy declaration.',
            'dc5.required' => 'Please accept the registration disclaimer.',
        ]);

        // Job openings arrive as a JSON array built by the form.
        $jobs = [];
        if (!empty($data['jobs'])) {
            $decoded = json_decode($data['jobs'], true);
            if (!is_array($decoded)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'The job openings could not be read. Please re-enter them.',
                    'errors' => ['jobs' => ['The job openings could not be read. Please re-enter them.']],
                ], 422);
            }

            $job = function ($row, $key) {
                return trim((string) ($row[$key] ?? ''));
            };

            foreach (array_slice($decoded, 0, 50) as $row) {
                if (!is_array($row) || $job($row, 'job_title') === '') {
                    continue;
                }
                $jobs[] = [
                    'job_title' => mb_substr($job($row, 'job_title'), 0, 150),
                    'job_qual' => mb_substr($job($row, 'job_qual'), 0, 200),
                    'job_skills' => mb_substr($job($row, 'job_skills'), 0, 200),
                    'job_exp' => mb_substr($job($row, 'job_exp'), 0, 100),
                    'job_vac' => mb_substr($job($row, 'job_vac'), 0, 10),
                    'job_loc' => mb_substr($job($row, 'job_loc'), 0, 150),
                    'job_type' => mb_substr($job($row, 'job_type'), 0, 50),
                ];
            }
        }

        if (in_array('Recruitment', $collab, true) && !count($jobs)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please add at least one job opening for Recruitment.',
                'errors' => ['jobs' => ['Please add at least one job opening for Recruitment.']],
            ], 422);
        }

        $path = null;
        $name = null;
        if ($request->hasFile('org_doc')) {
            $file = $request->file('org_doc');
            $path = $file->store('employer-documents', 'public');
            $name = basename($file->getClientOriginalName());
        }

        $registration = EmployerRegistration::create([
            'reference' => EmployerRegistration::makeReference(),
            'org_name' => trim($data['org_name']),
            'org_type' => $data['org_type'],
            'sector' => trim($data['sector']),
            'intl' => ($data['intl'] ?? 'No') === 'Yes' ? 'Yes' : 'No',
            'address' => trim($data['address']),
            'city' => trim($data['city']),
            'state' => trim($data['state']),
            'country' => trim($data['country']),
            'pin' => trim((string) ($data['pin'] ?? '')) ?: null,
            'website' => trim((string) ($data['website'] ?? '')) ?: null,
            'org_doc_path' => $path,
            'org_doc_name' => $name,
            'contact_name' => trim($data['contact_name']),
            'designation' => trim($data['designation']),
            'email' => trim($data['email']),
            'phone' => trim($data['phone']),
            'alt_phone' => trim((string) ($data['alt_phone'] ?? '')) ?: null,
            'alt_email' => trim((string) ($data['alt_email'] ?? '')) ?: null,
            'collab' => $collab,
            'collab_other' => trim((string) ($data['collab_other'] ?? '')) ?: null,
            'jobs' => $jobs ?: null,
            'job_note' => trim((string) ($data['job_note'] ?? '')) ?: null,
            'int_area' => trim((string) ($data['int_area'] ?? '')) ?: null,
            'int_dur' => trim((string) ($data['int_dur'] ?? '')) ?: null,
            'int_elig' => trim((string) ($data['int_elig'] ?? '')) ?: null,
            'int_num' => $data['int_num'] ?? null,
            'int_loc' => trim((string) ($data['int_loc'] ?? '')) ?: null,
            'int_sup' => trim((string) ($data['int_sup'] ?? '')) ?: null,
            'skills_req' => trim((string) ($data['skills_req'] ?? '')) ?: null,
            'remarks' => trim((string) ($data['remarks'] ?? '')) ?: null,
            'consents' => [
                'accurate_information' => true,
                'verification_authorised' => true,
                'genuine_opportunities' => true,
                'candidate_privacy' => true,
                'no_approval_guarantee' => true,
            ],
            'status' => 'pending',
            'is_read' => false,
        ]);

        \App\Support\FormNotifier::submitted('employer registration', [
            'Reference' => $registration->reference,
            'Organisation' => $registration->org_name,
            'Type / sector' => $registration->org_type . ' / ' . $registration->sector,
            'City / state' => $registration->city . ', ' . $registration->state,
            'Contact person' => $registration->contact_name . ' (' . $registration->designation . ')',
            'Phone' => $registration->phone,
            'Email' => $registration->email,
        ], $registration->email, $registration->contact_name, $registration->reference);

        return response()->json([
            'status' => 'success',
            'message' => 'Your Employer Registration has been submitted successfully.',
            'reference' => $registration->reference,
        ]);
    }

    /**
     * Membership landing page (navbar → Membership). Every section is
     * admin-editable through MembershipContent; contact tiles come from
     * Home → Admin Info like the rest of the site.
     */
    public function Membership()
    {
        return view('membership', [
            'content' => MembershipContent::content(MembershipContent::PAGE_MEMBERSHIP),
            'adminInfo' => \App\Models\AdminInfo::first(),
        ]);
    }

    /** Online membership application (Become a Member). */
    public function BecomeAMember()
    {
        return view('become-a-member', [
            'content' => MembershipContent::content(MembershipContent::PAGE_BECOME),
            // The fee actually due per category, so the form asks for payment
            // exactly when the server will require it. Every category is blank
            // until the office fills the amounts in under Membership ->
            // membership settings, and the form then behaves as before.
            'fees' => \App\Support\Membership::effectiveFeeTable(),
            'payNote' => \App\Support\Membership::paymentNote(),
            'bank' => \App\Models\BankDetail::first(),
        ]);
    }

    /** Membership benefits page. */
    public function MembershipBenefits()
    {
        return view('membership-benefits', [
            'content' => MembershipContent::content(MembershipContent::PAGE_BENEFITS),
            'adminInfo' => \App\Models\AdminInfo::first(),
        ]);
    }

    /** Member engagement page + interest form. */
    public function MemberEngagement()
    {
        return view('member-engagement', [
            'content' => MembershipContent::content(MembershipContent::PAGE_ENGAGEMENT),
            'adminInfo' => \App\Models\AdminInfo::first(),
            // Null until the office sets a fee, and then the form grows a
            // payment step. Membership -> membership settings.
            'fee' => \App\Support\Membership::feeFor(MembershipSubmission::TYPE_ENGAGEMENT),
            'payNote' => \App\Support\Membership::paymentNote(),
            'bank' => \App\Models\BankDetail::first(),
        ]);
    }

    /**
     * Donate page (frontend navbar → Donate). Its copy is admin-editable
     * through MembershipContent (Admin → Donate, a top-level menu), the same
     * storage/form as the other content pages.
     */
    public function Donate()
    {
        $content = MembershipContent::content(MembershipContent::PAGE_DONATE);

        // The page's cause cards are the admin-editable "cause cards" section
        // (Admin → Donate). Each card becomes one entry of the donation form's
        // campaign picker.
        $campaigns = array_values(array_map(
            fn ($item) => [(string) ($item['title'] ?? ''), (string) ($item['text'] ?? '')],
            array_filter(
                $content['cause_cards']['items'] ?? [],
                fn ($item) => trim((string) ($item['title'] ?? '')) !== ''
            )
        ));

        // "How we protect your payment" lines — the other editable block on
        // that page, one line per entry.
        $security = array_values(array_filter(array_map(
            fn ($item) => (string) ($item['text'] ?? ''),
            $content['security_cards']['items'] ?? []
        ), fn ($line) => trim($line) !== ''));

        return view('donate', [
            'content' => $content,
            'campaigns' => $campaigns,
            'security' => $security,
        ]);
    }

    /**
     * Online examination form page (Student Support → online exam form fill
     * up). Its text blocks are admin-editable through ExamFormContent
     * (Admin → Online Student → Exam Form), and the Exam Details step reads
     * its department / course options from the Academics master
     * (create_department / create_courses) — the same records the new-student
     * flow uses. Submitting stays client-side (demo mode) until an endpoint is
     * connected.
     */
    public function ExamForm()
    {
        $content = \App\Models\AboutUsContent::map(\App\Models\ExamFormContent::PAGE);

        // Department → course for the course dropdown; fetching the courses
        // once and grouping avoids a query per department.
        $coursesByDepartment = CreateCourse::orderBy('academic_course_name')
            ->get(['department', 'academic_course_name'])
            ->groupBy('department');

        $departments = CreateDepartment::orderBy('academic_department_name')
            ->pluck('academic_department_name')
            ->map(fn ($name) => [
                'name' => $name,
                'courses' => $coursesByDepartment->get($name, collect())
                    ->pluck('academic_course_name')->values()->all(),
            ])->values();

        // Payment step: the QR code and bank details the admin saved under
        // Bank Details, the same block the pledge page shows.
        $bank = \App\Models\BankDetail::first();
        $bank = $bank ? [
            'qr_url' => $bank->qr_image ? asset('storage/' . $bank->qr_image) : null,
            'holder' => $bank->holder_name,
            'account' => $bank->account_number,
            'ifsc' => $bank->ifsc_code,
            'bank' => $bank->bank_name,
            'branch' => $bank->branch_name,
        ] : null;

        return view('exam-portal', [
            'content' => $content,
            'departments' => $departments,
            // Theory / practical / processing amounts, read from the page's
            // admin-editable fee cards.
            'feeRates' => \App\Models\ExamFormContent::feeRates($content),
            'bank' => $bank,
            'steps' => array_values(array_map(
                fn ($i) => [(string) ($i['title'] ?? ''), (string) ($i['text'] ?? '')],
                array_filter($content['steps']['items'] ?? [], fn ($i) => trim((string) ($i['title'] ?? '')) !== '')
            )),
            'feeCards' => array_values(array_map(
                fn ($i) => [(string) ($i['icon'] ?? ''), (string) ($i['title'] ?? ''), (string) ($i['text'] ?? ''), (string) ($i['note'] ?? '')],
                $content['fee_cards']['items'] ?? []
            )),
            'faqs' => array_values(array_map(
                fn ($i) => [(string) ($i['title'] ?? ''), (string) ($i['text'] ?? '')],
                array_filter($content['faqs']['items'] ?? [], fn ($i) => trim((string) ($i['title'] ?? '')) !== '')
            )),
        ]);
    }

    /**
     * Status check for a membership application: the applicant enters the
     * reference number they were given on submission and sees where the review
     * has got to.
     *
     * Unlike the employer check, this one also asks for the mobile number the
     * application was made with, and compares the last ten digits. A membership
     * reference is a six-digit number inside a known prefix, so a reference on
     * its own would let anyone step through them and read other applicants'
     * names, categories and decisions. MembershipSubmission::statusPayload()
     * already excludes contact details and uploaded documents.
     */
    public function MembershipStatus(Request $request)
    {
        $data = $request->validate([
            'reference' => 'required|string|max:40',
            'mobile' => 'required|string|max:20',
        ], [
            'reference.required' => 'Please enter your application reference number.',
            'mobile.required' => 'Please enter the mobile number you applied with.',
        ]);

        $mobile = preg_replace('/\D+/', '', $data['mobile']);
        $submission = MembershipSubmission::where('reference', strtoupper(trim($data['reference'])))->first();

        // One message for "no such reference" and "wrong mobile" alike, so the
        // response cannot be used to confirm that a reference exists.
        $matches = $submission
            && strlen($mobile) >= 10
            && substr(preg_replace('/\D+/', '', (string) $submission->mobile), -10) === substr($mobile, -10);

        if (!$matches) {
            return response()->json([
                'status' => 'error',
                'message' => 'No application found for that reference number and mobile number. Please check both and try again.',
            ], 404);
        }

        $data = $submission->statusPayload();
        // An approved member can print their certificate straight from here. The link
        // is signed rather than plain, because membership login does not exist yet and
        // /membership/certificate/{id} would otherwise be guessable.
        if (\App\Support\Membership::certified($submission)) {
            $data['certificate_url'] = \Illuminate\Support\Facades\URL::signedRoute(
                'membership-certificate-mine',
                ['id' => $submission->id]
            );
        }

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    /**
     * Store a Become a Member application. The form carries many optional
     * fields, so every submitted value is kept in the payload JSON and the
     * admin reads it from there; uploaded documents go to
     * storage/app/public/membership.
     */
    public function StoreMembershipApplication(Request $request)
    {
        $fileKeys = ['photo', 'idFile', 'eduDoc', 'profDoc', 'expDoc', 'cv', 'otherDoc'];

        $requirements = [
            'name' => 'required|string|min:2|max:200',
            'email' => 'required|email|max:200',
            'mobile' => ['required', 'string', 'regex:/^[+\d][\d\s()\-]{7,16}$/'],
            'category' => 'required|string|in:' . implode(',', MembershipSubmission::CATEGORIES),
            'decl' => 'required',
            'terms' => 'required',
            'privacy' => 'required',
            'photo' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'idFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
        foreach (['eduDoc', 'profDoc', 'expDoc', 'cv', 'otherDoc'] as $key) {
            $requirements[$key] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
        }

        // Payment is asked for only when the office has set a fee for the chosen
        // category (Membership -> membership settings). The amount itself is never
        // taken from the form; it is read from the settings when the row is written.
        \App\Support\Membership::prepare($request);
        $feeDue = \App\Support\Membership::feeFor(
            MembershipSubmission::TYPE_MEMBERSHIP,
            (string) $request->input('category'),
        );
        if ($feeDue !== null) {
            $requirements += \App\Support\Membership::paymentRules();
        }

        $data = $request->validate($requirements, [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'mobile.required' => 'Please enter your mobile number.',
            'mobile.regex' => 'Please enter a valid mobile number.',
            'category.required' => 'Please choose a membership category.',
            'category.in' => 'Please choose a membership category from the list.',
            'decl.required' => 'Please accept the declaration.',
            'terms.required' => 'Please accept the Terms & Conditions.',
            'privacy.required' => 'Please accept the privacy consent.',
            'photo.required' => 'Please upload your profile photograph.',
            'photo.mimes' => 'The profile photograph must be a JPG, JPEG or PNG file.',
            'photo.max' => 'The profile photograph must not be larger than 2 MB.',
            'idFile.required' => 'Please upload your identity proof document.',
            'idFile.mimes' => 'Uploaded documents must be PDF, JPG, JPEG or PNG files.',
            'idFile.max' => 'Each document must not be larger than 5 MB.',
            'payment_mode.required' => 'Please choose how you paid the membership fee.',
            'payment_reference.required' => 'Please enter the UPI / transaction reference number.',
            'payment_date.required' => 'Please enter the date you paid.',
            'payment_date.before_or_equal' => 'The payment date cannot be in the future.',
            'payment_screenshot.required' => 'Please upload the payment screenshot or receipt.',
            'payment_screenshot.mimes' => 'The payment proof must be a PDF, JPG, JPEG or PNG file.',
            'payment_screenshot.max' => 'The payment proof must not be larger than 5 MB.',
        ]);

        $files = [];
        foreach ($fileKeys as $key) {
            if (!$request->hasFile($key)) {
                continue;
            }
            $file = $request->file($key);
            $files[$key] = [
                'path' => $file->store('membership', 'public'),
                'name' => basename($file->getClientOriginalName()),
                'size' => $file->getSize(),
            ];
        }

        // The payment proof goes to its own column, not into the documents bundle,
        // and the payment fields are not repeated in the payload JSON.
        $proofPath = ($feeDue !== null && $request->hasFile('payment_screenshot'))
            ? $request->file('payment_screenshot')->store('membership/payments', 'public')
            : null;

        $payload = $this->membershipPayload($request->except(array_merge($fileKeys, [
            '_token', 'payment_mode', 'payment_reference', 'payment_date', 'payment_bank', 'payment_screenshot',
        ])));

        $submission = MembershipSubmission::create([
            'type' => MembershipSubmission::TYPE_MEMBERSHIP,
            'reference' => MembershipSubmission::makeReference(MembershipSubmission::TYPE_MEMBERSHIP),
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'mobile' => trim($data['mobile']),
            'category' => $data['category'],
            'city' => trim((string) ($payload['city'] ?? '')) ?: null,
            'state' => trim((string) ($payload['state'] ?? '')) ?: null,
            'status' => 'pending',
            'is_read' => false,
            'payload' => $payload,
            'files' => $files ?: null,
        ] + \App\Support\Membership::paymentColumns($data, $feeDue, $proofPath));

        \App\Support\FormNotifier::submitted('membership application', [
            'Reference' => $submission->reference,
            'Name' => $submission->name,
            'Category' => $submission->category,
            'City / state' => trim(($submission->city ?? '') . ', ' . ($submission->state ?? ''), ', '),
            'Mobile' => $submission->mobile,
            'Email' => $submission->email,
            'Fee claimed paid' => $submission->payment_required
                ? (number_format((float) $submission->payment_amount, 2) . ' by ' . ($submission->payment_mode === 'qr' ? 'UPI / QR' : 'bank transfer') . ', ref ' . $submission->payment_reference)
                : 'no fee set for this category',
        ], $submission->email, $submission->name, $submission->reference);

        return response()->json([
            'status' => 'success',
            'message' => 'Your membership application has been submitted successfully.',
            'reference' => $submission->reference,
        ]);
    }

    /** Store a Member Engagement interest form submission. */
    public function StoreMemberEngagement(Request $request)
    {
        // Payment is asked for only when the office has set a fee for this form
        // (Membership -> membership settings). The amount is read from the
        // settings, never from the form.
        \App\Support\Membership::prepare($request);
        $feeDue = \App\Support\Membership::feeFor(MembershipSubmission::TYPE_ENGAGEMENT);

        $data = $request->validate((($feeDue !== null) ? \App\Support\Membership::paymentRules() : []) + [
            'memNo' => 'required|string|max:60',
            'name' => 'required|string|min:2|max:200',
            'cat' => 'required|string|in:' . implode(',', MembershipSubmission::CATEGORIES),
            'email' => 'required|email|max:200',
            'mobile' => ['required', 'string', 'regex:/^[+\d][\d\s()\-]{7,16}$/'],
            'skills' => 'required|string|max:500',
            'expertise' => 'required|string|max:500',
            'c1' => 'required',
            'c2' => 'required',
        ], [
            'memNo.required' => 'Please enter your membership number.',
            'name.required' => 'Please enter your full name.',
            'cat.required' => 'Please choose your membership category.',
            'cat.in' => 'Please choose a membership category from the list.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'mobile.required' => 'Please enter your mobile number.',
            'mobile.regex' => 'Please enter a valid mobile number.',
            'skills.required' => 'Please enter your key skills.',
            'expertise.required' => 'Please enter your area of expertise.',
            'c1.required' => 'Please confirm that the information provided is accurate.',
            'c2.required' => 'Please agree to follow the applicable policies and guidelines.',
        ] + \App\Support\Membership::paymentMessages());

        $proofPath = ($feeDue !== null && $request->hasFile('payment_screenshot'))
            ? $request->file('payment_screenshot')->store('membership/payments', 'public')
            : null;

        $payload = $this->membershipPayload($request->except(
            array_merge(['_token'], \App\Support\Membership::paymentFields())
        ));

        $submission = MembershipSubmission::create([
            'type' => MembershipSubmission::TYPE_ENGAGEMENT,
            'reference' => MembershipSubmission::makeReference(MembershipSubmission::TYPE_ENGAGEMENT),
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'mobile' => trim($data['mobile']),
            'category' => $data['cat'],
            'city' => trim((string) ($payload['city'] ?? '')) ?: null,
            'state' => trim((string) ($payload['state'] ?? '')) ?: null,
            'status' => 'pending',
            'is_read' => false,
            'payload' => $payload,
        ] + \App\Support\Membership::paymentColumns($data, $feeDue, $proofPath));

        \App\Support\FormNotifier::submitted('member engagement request', [
            'Reference' => $submission->reference,
            'Name' => $submission->name,
            'Category' => $submission->category,
            'City / state' => trim(($submission->city ?? '') . ', ' . ($submission->state ?? ''), ', '),
            'Mobile' => $submission->mobile,
            'Email' => $submission->email,
        ], $submission->email, $submission->name, $submission->reference);

        return response()->json([
            'status' => 'success',
            'message' => 'Your engagement interest has been submitted successfully.',
            'reference' => $submission->reference,
        ]);
    }

    /** Keep only scalar/array-of-scalar submitted values, trimmed and compact. */
    private function membershipPayload(array $values): array
    {
        $payload = [];
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                $list = [];
                foreach ($value as $item) {
                    if (is_scalar($item) && trim((string) $item) !== '') {
                        $list[] = trim((string) $item);
                    }
                }
                if ($list) {
                    $payload[$key] = $list;
                }
            } elseif (is_scalar($value) && trim((string) $value) !== '') {
                $payload[$key] = trim((string) $value);
            }
        }

        return $payload;
    }

    /** Membership → Awards & Recognition. */
    public function AwardsRecognition()
    {
        return view('awards-recognition', [
            'content' => MembershipContent::content(MembershipContent::PAGE_AWARDS),
            'adminInfo' => \App\Models\AdminInfo::first(),
        ]);
    }

    /** Membership → Award Nomination (online nomination form). */
    public function AwardNomination()
    {
        return view('award-nomination', [
            'content' => MembershipContent::content(MembershipContent::PAGE_NOMINATION),
            'adminInfo' => \App\Models\AdminInfo::first(),
            // Null until the office sets a fee, and then the form grows a
            // payment step. Membership -> membership settings.
            'fee' => \App\Support\Membership::feeFor(MembershipSubmission::TYPE_NOMINATION),
            'payNote' => \App\Support\Membership::paymentNote(),
            'bank' => \App\Models\BankDetail::first(),
        ]);
    }

    /** Membership → Honorary Awards. */
    public function HonoraryAwards()
    {
        return view('honorary-awards', [
            'content' => MembershipContent::content(MembershipContent::PAGE_HONORARY),
            'adminInfo' => \App\Models\AdminInfo::first(),
            // Null until the office sets a fee, and then the form grows a
            // payment step. Membership -> membership settings.
            'fee' => \App\Support\Membership::feeFor(MembershipSubmission::TYPE_HONORARY),
            'payNote' => \App\Support\Membership::paymentNote(),
            'bank' => \App\Models\BankDetail::first(),
        ]);
    }

    /** Membership → Social & Community Engagement. */
    public function SocialCommunityEngagement()
    {
        return view('social-community-engagement', [
            'content' => MembershipContent::content(MembershipContent::PAGE_COMMUNITY),
            'adminInfo' => \App\Models\AdminInfo::first(),
            // Null until the office sets a fee, and then the form grows a
            // payment step. Membership -> membership settings.
            'fee' => \App\Support\Membership::feeFor(MembershipSubmission::TYPE_COMMUNITY),
            'payNote' => \App\Support\Membership::paymentNote(),
            'bank' => \App\Models\BankDetail::first(),
        ]);
    }

    /** Membership → Join as a Consultant. */
    public function Consultant()
    {
        return view('consultant', [
            'content' => MembershipContent::content(MembershipContent::PAGE_CONSULTANT),
            'adminInfo' => \App\Models\AdminInfo::first(),
            // Null until the office sets a fee, and then the form grows a
            // payment step. Membership -> membership settings.
            'fee' => \App\Support\Membership::feeFor(MembershipSubmission::TYPE_CONSULTANT),
            'payNote' => \App\Support\Membership::paymentNote(),
            'bank' => \App\Models\BankDetail::first(),
        ]);
    }

    /** Membership → Volunteer With Us. */
    public function BecomeAVolunteer()
    {
        return view('become-a-volunteer', [
            'content' => MembershipContent::content(MembershipContent::PAGE_VOLUNTEER),
            'adminInfo' => \App\Models\AdminInfo::first(),
            // Null until the office sets a fee, and then the form grows a
            // payment step. Membership -> membership settings.
            'fee' => \App\Support\Membership::feeFor(MembershipSubmission::TYPE_VOLUNTEER),
            'payNote' => \App\Support\Membership::paymentNote(),
            'bank' => \App\Models\BankDetail::first(),
        ]);
    }

    /**
     * Shared endpoint for the Membership sub-page forms (award nomination,
     * honorary award, community engagement, consultant). Each page posts a
     * different field set, so everything lands in the payload JSON and the
     * admin reads it from there; uploads go to storage/app/public/membership.
     */
    public function StoreMembershipForm(Request $request, string $type)
    {
        if (!array_key_exists($type, MembershipSubmission::TYPES)) {
            abort(404);
        }

        // Payment is asked for only when the office has set a fee for this form
        // (Membership -> membership settings). The amount is read from the
        // settings, never from the form.
        \App\Support\Membership::prepare($request);
        $feeDue = \App\Support\Membership::feeFor($type);
        if ($feeDue !== null) {
            $request->validate(
                \App\Support\Membership::paymentRules(),
                \App\Support\Membership::paymentMessages()
            );
        }

        $payload = $this->membershipPayload($request->except(
            array_merge(['_token'], \App\Support\Membership::paymentFields())
        ));
        if (!$payload) {
            return response()->json([
                'message' => 'Please complete the form before submitting.',
                'errors' => ['form' => ['The form is empty.']],
            ], 422);
        }

        // Uploads: one entry per uploaded file, keyed by its field name.
        $files = [];
        foreach ($request->allFiles() as $key => $uploaded) {
            // The payment proof is held in its own column, not with the answers.
            if ($key === 'payment_screenshot') {
                continue;
            }
            $list = is_array($uploaded) ? $uploaded : [$uploaded];
            $list = array_values(array_filter($list, fn ($f) => $f && $f->isValid()));
            foreach ($list as $i => $file) {
                $fieldKey = count($list) > 1 ? $key . '_' . ($i + 1) : $key;
                $files[$fieldKey] = [
                    'path' => $file->store('membership', 'public'),
                    'name' => basename($file->getClientOriginalName()),
                    'size' => $file->getSize(),
                ];
            }
        }

        $first = fn (array $keys) => collect($keys)->map(fn ($k) => $payload[$k] ?? null)->first(fn ($v) => is_string($v) && trim($v) !== '');

        $submission = MembershipSubmission::create([
            'type' => $type,
            'reference' => MembershipSubmission::makeReference($type),
            'name' => $first(['name', 'fullName', 'nomineeName', 'nominee_name', 'f_name', 'p_contact', 'contactPerson', 'candidateName']),
            'email' => $first(['email', 'nomineeEmail', 'nominee_email', 'p_email', 'contactEmail', 'f_email']),
            'mobile' => $first(['mobile', 'phone', 'p_mobile', 'contactMobile', 'whatsapp']),
            'category' => $first(['award', 'awardCategory', 'category', 'hcat', 'cat', 'consultType']),
            'city' => $first(['city', 'district', 'location', 'p_loc']),
            'state' => $first(['state']),
            'status' => 'pending',
            'is_read' => false,
            'payload' => $payload,
            'files' => $files ?: null,
        ] + \App\Support\Membership::paymentColumns(
            $request->only(\App\Support\Membership::paymentFields()),
            $feeDue,
            ($feeDue !== null && $request->hasFile('payment_screenshot'))
                ? $request->file('payment_screenshot')->store('membership/payments', 'public')
                : null
        ));

        \App\Support\FormNotifier::submitted(str_replace(['-', '_'], ' ', $type) . ' form', [
            'Reference' => $submission->reference,
            'Name' => $submission->name,
            'Category' => $submission->category,
            'City / state' => trim(($submission->city ?? '') . ', ' . ($submission->state ?? ''), ', '),
            'Mobile' => $submission->mobile,
            'Email' => $submission->email,
        ], $submission->email, $submission->name, $submission->reference);

        return response()->json([
            'status' => 'success',
            'message' => 'Your submission has been received successfully.',
            'reference' => $submission->reference,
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

        \App\Support\FormNotifier::submitted('job application', [
            'Position' => $application->job_title,
            'Organisation' => $application->organization,
            'Name' => $application->name,
            'Phone' => $application->phone,
            'Email' => $application->email,
            'Experience' => $application->experience,
            'Note' => $application->note,
        ], $application->email, $application->name, 'JA-' . $application->id);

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

        // Admission enquiries (CRM): every website message becomes a lead (or a note on the same phone's lead).
        \App\Support\LeadService::fromContactMessage($contactMessage);

        \App\Support\FormNotifier::submitted('contact message', [
            'Topic' => $topic,
            'Name' => $contactMessage->name,
            'Phone' => $contactMessage->phone,
            'Email' => $contactMessage->email,
            'Message' => $contactMessage->message,
        ], $contactMessage->email, $contactMessage->name, 'CM-' . $contactMessage->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you! Your message has been received. Our team will contact you shortly.',
            'id' => $contactMessage->id,
        ]);
    }

    /**
     * Public page for one "trending course" poster. When the card is linked to
     * a course master row, the page shows that row's real duration,
     * eligibility, overview, objectives, outcomes and careers, plus a link to
     * the full syllabus. An unlinked poster shows only what the poster states.
     */
    public function CourseDetail($id)
    {
        $course = CourseContent::with('academicCourse')->findOrFail($id);
        $programme = $course->academicCourse;

        $subjectCount = 0;
        if ($programme) {
            $subjectCount = \App\Models\Syllabus::where('course', $programme->academic_course_name)->count();
        }

        return view('course-detail', compact('course', 'programme', 'subjectCount'));
    }

    /**
     * Public programme page for an academic course (create_courses): key facts,
     * overview, objectives, outcomes, the subject-wise syllabus and careers.
     * The slug is cosmetic; a wrong or missing slug redirects to the canonical URL.
     */
    public function ProgrammeDetail($id, $slug = null)
    {
        $course = CreateCourse::findOrFail($id);
        $canonical = route('programme-detail', [$course->id, \Illuminate\Support\Str::slug($course->academic_course_name) ?: 'course']);
        if (url()->current() !== $canonical) {
            return redirect($canonical, 301);
        }
        $subjects = \App\Models\Syllabus::where('course', $course->academic_course_name)->orderBy('id')->get();
        $hours = $subjects->sum(fn ($s) => (is_numeric($s->theory_max_hours) ? (int) $s->theory_max_hours : 0) + (is_numeric($s->practical_max_hours) ? (int) $s->practical_max_hours : 0));
        $terms = $subjects->groupBy(fn ($s) => trim(implode(' – ', array_filter([$s->year, $s->semester]))));

        return view('programme-detail', compact('course', 'subjects', 'terms', 'hours', 'canonical'));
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
