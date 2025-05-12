<?php

namespace App\Http\Controllers;

use App\Models\LandingContents;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function WhoWeAre()
    {
        $headline = LandingContents::select('landing_headline')->get();
        return view("aboutus.aboutus", compact('headline'));
    }
    public function OurVissionMission()
    {
        return view("aboutus.ourvissionmission");
    }
    public function DirecterMessage()
    {
        return view("aboutus.directormessage");
    }
    public function WhyChooseUs()
    {
        return view("aboutus.whychooseus");
    }
    public function AccreditationsAffiliations()
    {
        return view("aboutus.accreditations-affiliations");
    }
    public function StudentSuccessStory()
    {
        return view("aboutus.studentstory");
    }
    public function OurFacilites()
    {
        return view("aboutus.ourFacilites");
    }
    public function QualityPolicy()
    {
        return view("aboutus.qualitypolicy");
    }
     public function SocialResponsibility()
    {
        return view("aboutus.social-responsibility");
    }
     public function CarrierOpportunites()
    {
        return view("aboutus.carrier-opportunites");
    }
}
