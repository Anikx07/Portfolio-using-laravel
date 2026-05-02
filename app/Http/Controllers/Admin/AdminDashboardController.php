<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Message;
use App\Models\Skill;
use App\Models\Publication;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_projects'    => Portfolio::count(),
            'published'         => Portfolio::published()->count(),
            'drafts'            => Portfolio::where('status', 'draft')->count(),
            'unread_messages'   => Message::unread()->count(),
            'total_skills'      => Skill::count(),
            'total_publications'=> Publication::count(),
        ];

        $recentMessages  = Message::latest()->take(5)->get();
        $recentProjects  = Portfolio::with('category')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recentMessages', 'recentProjects'));
    }
}