<?php

namespace App\Http\Controllers;

use App\Models\BlogsContent;
use App\Models\TestimonialContent;
use App\Models\CampusContents;
use App\Models\CourseContent;
use App\Models\CreateCourse;
use App\Models\LandingContents;
use App\Models\MemberContent;
use App\Models\NoticeContent;
use App\Models\PlacementpartnerContent;
use App\Models\StudentPersonalDetails;
use App\Models\LandingStatistic;
use App\Models\AddInstitute;
use App\Models\YoutubeContent;
use App\Models\LatestNews;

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
        $landingblogs->each(function ($singleblog) {
            $words = str_word_count($singleblog->blog_content, 1);
            $singleblog->truncated_text =
                count($words) > 25
                    ? implode(" ", array_slice($words, 0, 25)) . "..."
                    : $singleblog->blog_content;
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
                "statsCourses",
                "statsStudents",
                "statsPlacements",
                "statsMembers",
                "statsCenters",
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
            $words = str_word_count($singleblog->blog_content, 1);
            $singleblog->truncated_text =
                count($words) > 40
                    ? implode(" ", array_slice($words, 0, 40)) . "..."
                    : $singleblog->blog_content;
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

    public function AllPartners()
    {
        $partners = PlacementpartnerContent::orderBy("id", "desc")->get();
        return view('all-partners', compact('partners'));
    }

    public function CourseDetail($id)
    {
        $course = CourseContent::findOrFail($id);
        return view('course-detail', compact('course'));
    }
}
