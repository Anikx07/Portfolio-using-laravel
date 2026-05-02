<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;

class AdminPublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::ordered()->paginate(15);
        return view('admin.publications.index', compact('publications'));
    }

    public function create()
    {
        return view('admin.publications.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatePublication($request);
        Publication::create($data);
        return redirect()->route('admin.publications.index')->with('success', 'Publication added.');
    }

    public function edit(Publication $publication)
    {
        return view('admin.publications.edit', compact('publication'));
    }

    public function update(Request $request, Publication $publication)
    {
        $publication->update($this->validatePublication($request));
        return redirect()->route('admin.publications.index')->with('success', 'Publication updated.');
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();
        return redirect()->route('admin.publications.index')->with('success', 'Deleted.');
    }

    public function show(Publication $publication) { return redirect()->route('admin.publications.index'); }

    private function validatePublication(Request $request): array
    {
        return $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'institution' => ['nullable', 'string', 'max:200'],
            'year'        => ['required', 'integer', 'min:2000', 'max:2099'],
            'link'        => ['nullable', 'url'],
            'type'        => ['required', 'in:Thesis,Research Paper,Article,Certificate,Other'],
            'is_visible'  => ['boolean'],
        ]);
    }
}