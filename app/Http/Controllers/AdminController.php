<?php

namespace App\Http\Controllers;

use App\Models\CampusContents;
use App\Models\LandingContents;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        return view('admindashboard.dashboard');
    }

    public function UpdateLandingContent(Request $request)
    {
        $getData = $request->validate([
            'website-headline' => 'required|min:2',
            'website-video-tagline' => 'required',
            'website-video' => 'required|mimes:mp4,avi,mkv|max:1000'
        ], [
            'website-headline.required' => 'The headline is required!',
            'website-headline.min' => 'The headline must be at least 2 characters long!',
            'website-video-tagline.required' => 'The video tagline is required!',
            'website-video.required' => 'A video file is required!',
            'website-video.mimes' => 'The video must be an MP4, AVI, or MKV file!',
            'website-video.max' => 'The video file size must not exceed 1000 KB!',

        ]);

        $matchData = [
            'landing_headline' => $getData['website-headline'],
            'landing_videotagline' => $getData['website-video-tagline'],
        ];

        if ($request->hasFile('website-video')) {
            $matchData['landing_videofile'] = $request->file('website-video')->store('landingvideo', 'public');
        }

        $landingData = LandingContents::find(6);
        $landingData->update($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Landing content updated successfully!'
        ]);
    }

    public function UpdateCampusContent(Request $request)
    {
        $getData = $request->validate([
            'website-campus-images-tagline' => 'required|min:2',
            'website-campus-images' => 'required|mimes:png,jpg,jpeg|max:150'
        ], [
            'website-campus-images-tagline.required' => 'The campus images tagline is required!',
            'website-campus-images-tagline.min' => 'The campus images tagline must be at least 2 characters long!',
            'website-campus-images.required' => 'A Img file is required!',
            'website-campus-images.mimes' => 'The file must be an png, jpg, or jpeg file!',
            'website-campus-images.max' => 'The Img file size must not exceed 150 KB!',

        ]);

        $matchData = [
            'img_tag' => $getData['website-campus-images-tagline'],
        ];

        if ($request->hasFile('website-campus-images')) {
            $matchData['campus_img'] = $request->file('website-campus-images')->store('landingcampus', 'public');
        }

        $landingcampuscontent = CampusContents::find(1);
        $landingcampuscontent->update($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Landing courses updated successfully!'
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('Adminlogin')->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Cache-Control' => 'post-check=0, pre-check=0',
            'Pragma' => 'no-cache'
        ])->with('adminLogout', 'Admin logout successfully!');
    }
}
