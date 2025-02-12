<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class footerController extends Controller
{
    public function privacy_policy()
    {
        $title = 'privacy-policy';
        return view('privacy-policy', compact('title'));
    }

    public function disclaimer()
    {
        $title = 'disclaimer';
        return view('disclaimer', compact('title'));
    }

    public function termandconditions()
    {
        $title = 'termandconditions';
        return view('termandconditions', compact('title'));
    }

    public function referandearn()
    {
        $title = 'referandearn';
        return view('referandearn', compact('title'));
    }

    public function refundandcancellation()
    {
        $title = 'refundandcancellation';
        return view('refundandcancellation', compact('title'));
    }

    public function feedbackandsuggestion()
    {
        $title = 'feedbackandsuggestion';
        return view('feedbackandsuggestion', compact('title'));
    }
    public function complainbox()
    {
        $title = 'complainbox';
        return view('complainbox', compact('title'));
    }
}
