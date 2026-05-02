<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Skill;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = Portfolio::published()
            ->featured()
            ->with('category')
            ->ordered()
            ->take(6)
            ->get();

        $skillGroups = Skill::groupedByCategory();

        return view('home.index', compact('featuredProjects', 'skillGroups'));
    }
}