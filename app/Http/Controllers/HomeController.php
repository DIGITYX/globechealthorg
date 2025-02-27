<?php

namespace App\Http\Controllers;

use App\Models\BlogsContent;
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
        $landingCourses = CourseContent::orderBy('id', 'desc')->get();
        $landingVideos = YoutubeContent::orderBy('id', 'desc')->get();
        $landingTraingpartner = [];
        PlacementpartnerContent::chunk(8, function ($chunk) use (&$landingTraingpartner){
            foreach ($chunk as $partner) {
                $landingTraingpartner[] = $partner;
            }
        });
        $landingmember = MemberContent::all();
        $landingblogs = BlogsContent::orderBy('id', 'desc')->take(3)->get();
        $text = $landingblogs->blog_content;
        $wordCount = str_word_count($text);
        if ($wordCount > 25) {
            $words = str_word_count($text, 1);
            $truncatedText = implode(' ', array_slice($words, 0, 25)) . '...';
        } else {
            $truncatedText = $text;
        }
        return view('index', compact('socialComponents', 'landingCourses', 'landingVideos', 'landingTraingpartner', 'landingmember', 'landingblogs', 'truncatedText'));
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
