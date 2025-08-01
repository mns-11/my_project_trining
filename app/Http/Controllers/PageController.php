<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use App\Models\HackathonStat;

class PageController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::orderBy('order')->get();
        $stats = HackathonStat::all();

        return view('your-view-name', compact('teamMembers', 'stats'));
    }
}