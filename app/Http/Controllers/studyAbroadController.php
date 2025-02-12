<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class studyAbroadController extends Controller
{
    public function uncadmission()
    {
        $title = 'Universityadmission';
        return view('university-colleges-admission-process', compact('title'));
    }

    public function documentation()
    {
        $title = 'Documentation';
        return view('all-documentation-for-abroad', compact('title'));
    }

    public function embassyProcess()
    {
        $title = 'EmbassyProcess';
        return view('embassy-processes', compact('title'));
    }

    public function foreignExchange()
    {
        $title = 'ForeignExchange';
        return view('forex', compact('title'));
    }

    public function visaAssistance()
    {
        $title = 'VisaAssistance';
        return view('visa', compact('title'));
    }

    public function travelAssistance()
    {
        $title = 'TravelAssistance';
        return view('travel', compact('title'));
    }

    public function airportPickup()
    {
        $title = 'AirportPickup';
        return view('pickup', compact('title'));
    }

    public function accomodationFacilities()
    {
        $title = 'AccomodationFacilities';
        return view('accomodation', compact('title'));
    }

    public function campusSupport()
    {
        $title = 'CampusSupport';
        return view('campus-support', compact('title'));
    }

    public function bankloanAssistance()
    {
        $title = 'BankloanAssistance';
        return view('bankloan-assistance', compact('title'));
    }

}
