<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class studyinIndiacontroller extends Controller
{

    public function engineeringinIndia()
    {
        $title = 'Engineeringinindia';
        return view('engineering-in-india', compact('title'));
    }

    public function hotelManagement()
    {
        $title = 'Hotelmanagement';
        return view('hotelmanagement-in-india', compact('title'));
    }

    public function PhysicalEducation()
    {
        $title = 'PhysicalEducation';
        return view('physicaleducation-in-india', compact('title'));
    }

    public function Science()
    {
        $title = 'Science';
        return view('science-in-india', compact('title'));
    }

    public function Nursing()
    {
        $title = 'Nursing';
        return view('nursing-in-india', compact('title'));
    }

    public function Medical()
    {
        $title = 'Medical';
        return view('medical-in-india', compact('title'));
    }

    public function Architecture()
    {
        $title = 'Architecture';
        return view('architecture-in-india', compact('title'));
    }

    public function Design()
    {
        $title = 'Design';
        return view('design-in-india', compact('title'));
    }

    public function Journalism()
    {
        $title = 'Journalism';
        return view('journalism-in-india', compact('title'));
    }

    public function Agriculture()
    {
        $title = 'Agriculture';
        return view('agriculture-in-india', compact('title'));
    }

    public function Pharmacy()
    {
        $title = 'Pharmacy';
        return view('pharmacy-in-india', compact('title'));
    }

    public function Mphill()
    {
        $title = 'Mphill';
        return view('m-phill-in-india', compact('title'));
    }

    public function Management()
    {
        $title = 'Management';
        return view('management-in-india', compact('title'));
    }

    public function Education()
    {
        $title = 'Education';
        return view('education-in-india', compact('title'));
    }

    public function Commerce()
    {
        $title = 'Commerce';
        return view('commerce-in-india', compact('title'));
    }

    public function Law()
    {
        $title = 'Law';
        return view('law-in-india', compact('title'));
    }

    public function Paramedical()
    {
        $title = 'Paramedical';
        return view('paramedical-in-india', compact('title'));
    }

    public function PHD()
    {
        $title = 'PHD';
        return view('phd-in-india', compact('title'));
    }
}
