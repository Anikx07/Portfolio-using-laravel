<?php

namespace App\Http\Controllers;

use App\Models\Experience;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::visible()->ordered()->get()->groupBy('type');
        return view('experience.index', compact('experiences'));
    }
}