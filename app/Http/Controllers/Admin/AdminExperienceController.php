<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class AdminExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::ordered()->paginate(15);
        return view('admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateExperience($request);
        $data['technologies'] = array_filter(array_map('trim', explode(',', $request->input('technologies', ''))));
        Experience::create($data);
        return redirect()->route('admin.experiences.index')->with('success', 'Experience added.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $data = $this->validateExperience($request);
        $data['technologies'] = array_filter(array_map('trim', explode(',', $request->input('technologies', ''))));
        $experience->update($data);
        return redirect()->route('admin.experiences.index')->with('success', 'Experience updated.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        return redirect()->route('admin.experiences.index')->with('success', 'Deleted.');
    }

    public function show(Experience $experience) { return redirect()->route('admin.experiences.index'); }

    private function validateExperience(Request $request): array
    {
        return $request->validate([
            'title'        => ['required', 'string', 'max:200'],
            'organization' => ['nullable', 'string', 'max:200'],
            'description'  => ['nullable', 'string'],
            'type'         => ['required', 'string'],
            'start_date'   => ['nullable', 'date'],
            'end_date'     => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current'   => ['boolean'],
            'link'         => ['nullable', 'url'],
            'sort_order'   => ['integer'],
            'is_visible'   => ['boolean'],
        ]);
    }
}