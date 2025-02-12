<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $data['title'] = 'About';

        return view('about', $data);
          
    }

    public function about_us()
    {
        $data['title'] = 'About-Us';

        return view('about-us', $data);
          
    }

    public function our_mission()
    {
        $data['title'] = 'Our-Mission';

        return view('our-mission', $data);
          
    }

    public function our_vision()
    {
        $data['title'] = 'Our-Vission';

        return view('our-vision', $data);
          
    }

    public function our_approach()
    {
        $data['title'] = 'Our-Approach';

        return view('our-approach', $data);
          
    }

    public function why_us()
    {
        $data['title'] = 'Why-Us';

        return view('why-us', $data);
          
    }
}

