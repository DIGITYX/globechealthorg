<?php

namespace App\Http\Controllers;

use App\Models\LandingContents;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function WhyChooseUs()
    {
        $headline = LandingContents::select('landing_headline')->get();
        return view("aboutus.aboutus", compact('headline'));
    }

}
