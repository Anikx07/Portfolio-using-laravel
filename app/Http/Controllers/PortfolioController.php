<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    /**
     * Public portfolio listing with category filter.
     */
    public function index(Request $request)
    {
        $categories   = Category::ordered()->withCount('publishedPortfolios')->get();
        $activeSlug   = $request->query('category', 'all');

        $portfolios = Portfolio::published()
            ->byCategory($activeSlug)
            ->with('category')
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('portfolio.index', compact('categories', 'portfolios', 'activeSlug'));
    }

    /**
     * Portfolio detail page.
     */
    public function show(string $slug)
    {
        $portfolio = Portfolio::published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Portfolio::published()
            ->where('category_id', $portfolio->category_id)
            ->where('id', '!=', $portfolio->id)
            ->ordered()
            ->take(3)
            ->get();

        return view('portfolio.show', compact('portfolio', 'related'));
    }

    /**
     * AJAX filter endpoint — returns JSON for client-side rendering.
     */
    public function filter(Request $request): JsonResponse
    {
        $slug = $request->query('category', 'all');

        $items = Portfolio::published()
            ->byCategory($slug)
            ->with('category')
            ->ordered()
            ->get()
            ->map(fn($p) => [
                'id'           => $p->id,
                'title'        => $p->title,
                'slug'         => $p->slug,
                'description'  => $p->description,
                'thumbnail'    => $p->thumbnail_url,
                'category'     => $p->category->name ?? '',
                'technologies' => $p->tech_badges,
                'project_url'  => $p->project_url,
                'github_url'   => $p->github_url,
                'url'          => route('portfolio.show', $p->slug),
            ]);

        return response()->json(['data' => $items, 'category' => $slug]);
    }

    /**
     * REST API endpoint — all published items.
     */
    public function apiIndex(): JsonResponse
    {
        $items = Portfolio::published()->with('category')->ordered()->get();
        return response()->json(['data' => $items]);
    }

    /**
     * REST API endpoint — single item.
     */
    public function apiShow(string $slug): JsonResponse
    {
        $item = Portfolio::published()->with('category')->where('slug', $slug)->firstOrFail();
        return response()->json(['data' => $item]);
    }
}