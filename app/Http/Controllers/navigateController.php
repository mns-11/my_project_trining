<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class navigateController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function hakathon()
    {
        return view('hakathon');
    }

    public function team()
    {
        return view('team');
    }

    public function contact()
    {
        return view('contact');
    }

    public function dashborad()
    {
        return view('dashborad');
    }
}



