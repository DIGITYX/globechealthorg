<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class studyMbbsController extends Controller
{
    public function nepalmbbs()
    {
        $title = 'Nepalmbbs';
        return view('mbbs-nepal', compact('title'));
    }

    public function russiambbs()
    {
        $title = 'Russiambbs';
        return view('mbbs-russia', compact('title'));
    }

    public function kyrgyzstanmbbs()
    {
        $title = 'Kyrgyzstanmbbs';
        return view('mbbs-kyrgyzstan', compact('title'));
    }

    public function kazakhstanmbbs()
    {
        $title = 'Kazakhstanmbbs';
        return view('mbbs-kazakhstan', compact('title'));
    }

    public function ukrainembbs()
    {
        $title = 'Ukrainembbs';
        return view('mbbs-ukraine', compact('title'));
    }

    public function armeniambbs()
    {
        $title = 'Armeniambbs';
        return view('mbbs-armenia', compact('title'));
    }

    public function georgiambbs()
    {
        $title = 'Georgiambbs';
        return view('mbbs-georgia', compact('title'));
    }

    public function usambbs()
    {
        $title = 'Usambbs';
        return view('mbbs-usa', compact('title'));
    }

    public function ukmbbs()
    {
        $title = 'Ukmbbs';
        return view('mbbs-uk', compact('title'));
    }

    public function bangladeshmbbs()
    {
        $title = 'Bangladeshmbbs';
        return view('mbbs-bangladesh', compact('title'));
    }

    public function uzbekistanmbbs()
    {
        $title = 'Uzbekistanmbbs';
        return view('mbbs-uzbekistan', compact('title'));
    }

    public function philippinesmbbs()
    {
        $title = 'Philippinesmbbs';
        return view('mbbs-philippines', compact('title'));
    }

}
