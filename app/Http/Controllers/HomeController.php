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
        $landingmemberidCount = MemberContent::count();
        $landingblogs = BlogsContent::orderBy('id', 'desc')->take(3)->get();
        $landingblogs->map(function ($singleblog){
            $blogcontent = str_word_count($singleblog);
            if($blogcontent > 25){
                $blogwords = str_word_count($singleblog, 1);
                $truncatedText = implode(' ', array_slice($blogwords, 0, 25)) . '...';
            }else{
                $truncatedText = $singleblog->blog_content;
            }
            $singleblog->truncated_text = $truncatedText;
            return $truncatedText;
        });
        return view('index', compact('socialComponents', 'landingCourses', 'landingVideos', 'landingTraingpartner', 'landingmember', 'landingblogs', 'landingmemberidCount'));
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
