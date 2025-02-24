<?php

namespace App\Http\Controllers;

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
        $landingcontantsfetchData = LandingContents::find(6);
        return view('admindashboard.dashboard', compact('landingcontantsfetchData'));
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
