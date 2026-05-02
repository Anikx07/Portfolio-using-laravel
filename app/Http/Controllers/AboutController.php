<?php
// ── AboutController ───────────────────────────────────────────────
namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Experience;

class AboutController extends Controller
{
    public function index()
    {
        $skillGroups = Skill::groupedByCategory();
        $experiences = Experience::visible()->ordered()->get();
        return view('about.index', compact('skillGroups', 'experiences'));
    }
}