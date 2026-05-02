<?php

namespace App\Http\Controllers;

use App\Models\Skill;

class SkillController extends Controller
{
    public function index()
    {
        $skillGroups = Skill::groupedByCategory();
        return view('skills.index', compact('skillGroups'));
    }

    public function apiIndex(): \Illuminate\Http\JsonResponse
    {
        $grouped = Skill::groupedByCategory();
        return response()->json(['data' => $grouped]);
    }
}