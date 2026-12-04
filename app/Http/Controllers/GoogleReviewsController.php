<?php

namespace App\Http\Controllers;

use App\Support\GoogleReviews;

/** The Google reviews cards, loaded by the home page when the section scrolls into view. */
class GoogleReviewsController extends Controller
{
    public function show()
    {
        $data = GoogleReviews::get();

        return response()->view('partials.google-reviews-cards', ['g' => $data])
            ->header('Cache-Control', 'private, max-age=900')
            ->header('X-Robots-Tag', 'noindex');
    }
}
