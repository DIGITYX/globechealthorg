<?php

namespace App\Http\Controllers;

use App\Models\CampusContents;
use App\Models\LandingContents;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $landingComponent = LandingContents::find(6);
        $socialComponents = [];
        CampusContents::chunk(6, function ($chunk) use (&$socialComponents) {
            foreach ($chunk as $socialComponent) {
                $socialComponents[] = $socialComponent;
            }
        });
        return view('index', compact('landingComponent', 'socialComponents'));
    }

    public function LandingComponent()
    {
        $landingComponent = LandingContents::find(6);
        return response()->json($landingComponent);
    }
}
