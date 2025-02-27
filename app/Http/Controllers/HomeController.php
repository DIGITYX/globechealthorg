<?php

namespace App\Http\Controllers;

use App\Models\CampusContents;
use App\Models\CourseContent;
use App\Models\LandingContents;
use App\Models\MemberContent;
use App\Models\NoticeContent;
use App\Models\PlacementpartnerContent;
use App\Models\YoutubeContent;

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
        $landingCourses = CourseContent::all();
        $landingVideos = YoutubeContent::all();
        $landingTraingpartner = [];
        PlacementpartnerContent::chunk(8, function ($chunk) use (&$landingTraingpartner){
            foreach ($chunk as $partner) {
                $landingTraingpartner[] = $partner;
            }
        });
        $landingmember = MemberContent::all();
        return view('index', compact('socialComponents', 'landingCourses', 'landingVideos', 'landingTraingpartner', 'landingmember'));
    }

    public function LandingComponent()
    {
        $landingComponent = LandingContents::find(6);
        return response()->json([$landingComponent]);
    }

    public function LandingNotice()
    {
        $landingNotice = NoticeContent::all();
        return response()->json($landingNotice);
    }
}
