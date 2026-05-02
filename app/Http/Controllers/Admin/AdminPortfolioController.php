<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::with('category')->ordered()->paginate(15);
        return view('admin.portfolio.index', compact('portfolios'));
    }

    public function create()
    {
        $categories = Category::ordered()->get();
        return view('admin.portfolio.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePortfolio($request);
        $data['slug'] = Str::slug($data['title']);
        $data['technologies_used'] = $this->parseTech($request->input('technologies_used'));

        if ($request->hasFile('thumbnail_image')) {
            $data['thumbnail_image'] = $request->file('thumbnail_image')
                ->store('portfolio/thumbnails', 'public');
        }

        Portfolio::create($data);

        return redirect()->route('admin.portfolio.index')
            ->with('success', 'Project created successfully.');
    }

    public function show(Portfolio $portfolio)
    {
        return redirect()->route('portfolio.show', $portfolio->slug);
    }

    public function edit(Portfolio $portfolio)
    {
        $categories = Category::ordered()->get();
        return view('admin.portfolio.edit', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $data = $this->validatePortfolio($request, $portfolio->id);
        $data['technologies_used'] = $this->parseTech($request->input('technologies_used'));

        if ($request->hasFile('thumbnail_image')) {
            $data['thumbnail_image'] = $request->file('thumbnail_image')
                ->store('portfolio/thumbnails', 'public');
        }

        $portfolio->update($data);

        return redirect()->route('admin.portfolio.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();
        return redirect()->route('admin.portfolio.index')
            ->with('success', 'Project deleted.');
    }

    public function toggleStatus(Portfolio $portfolio)
    {
        $portfolio->update([
            'status' => $portfolio->status === 'published' ? 'draft' : 'published',
        ]);
        return back()->with('success', 'Status updated.');
    }

    private function validatePortfolio(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title'            => ['required', 'string', 'max:200'],
            'description'      => ['required', 'string'],
            'full_description' => ['nullable', 'string'],
            'category_id'      => ['required', 'exists:categories,id'],
            'project_type'     => ['required', 'in:Application,Web Development,Publication,Others'],
            'project_url'      => ['nullable', 'url'],
            'github_url'       => ['nullable', 'url'],
            'thumbnail_image'  => ['nullable', 'image', 'max:2048'],
            'status'           => ['required', 'in:published,draft'],
            'is_featured'      => ['boolean'],
            'sort_order'       => ['integer'],
        ]);
    }

    private function parseTech(?string $input): array
    {
        if (!$input) return [];
        return array_values(array_filter(array_map('trim', explode(',', $input))));
    }
}