<?php

namespace App\Http\Controllers;

use App\Models\CampusContents;
use App\Models\CourseContent;
use App\Models\LandingContents;
use App\Models\NoticeContent;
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
        return view('index', compact('socialComponents'));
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

    public function LandingCourse()
    {
        $landingCourse = CourseContent::all();
        return response()->json($landingCourse);
    }
}
