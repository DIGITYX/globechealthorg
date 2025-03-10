<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function WhoweAre()
    {
        return view('aboutus.whoweare');
    }

    public function OurMissionVission()
    {
        return view('aboutus.ourmissionvission');
    }

    public function DirectorMessage()
    {
        return view('aboutus.directormessage');
    }

    public function WhyChooseUs()
    {
        return view('aboutus.whychooseus');
    }

    public function AccreditationsAffiliations()
    {
        return view('aboutus.accreditationsaffiliations');
    }

    public function StudentSuccessStories()
    {
        return view('aboutus.studentsuccessstories');
    }

    public function OurFacilities()
    {
        return view('aboutus.ourfacilities');
    }

    public function QualityPolicy()
    {
        return view('aboutus.qualitypolicy');
    }

    public function SocialResponsibility()
    {
        return view('aboutus.socialresponsibility');
    }

    public function CareersOpportunities()
    {
        return view('aboutus.careersopportunities');
    }

    public function admissionFormtwo()
    {
        return view('studentsupport.student-portal');
    }

    public function idCard()
    {
        return view('studentsupport.idCard');
    }
    public function marksheet()
    {
        return view('studentsupport.marksheet');
    }
}
