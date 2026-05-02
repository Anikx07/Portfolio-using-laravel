@extends('layouts.app')
@section('title', 'Portfolio – Emran Bhuiyan')
@section('meta_description', 'Explore my portfolio of web applications, tools, and open-source projects.')

@push('styles')
<style>
.portfolio-hero {
    padding: 5rem 2rem 3rem;
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
}

.filter-bar {
    display: flex;
    justify-content: center;
    gap: 0.6rem;
    flex-wrap: wrap;
    margin: 2.5rem 0;
    padding: 0 1rem;
}

.filter-btn {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.78rem;
    font-weight: 500;
    padding: 0.5rem 1.2rem;
    border-radius: 50px;
    border: 1px solid var(--space-border);
    background: transparent;
    color: var(--space-muted);
    cursor: pointer;
    letter-spacing: 0.06em;
    transition: all 0.2s;
}

.filter-btn:hover {
    border-color: rgba(112, 66, 248, 0.4);
    color: var(--space-white);
}

.filter-btn.active {
    background: linear-gradient(135deg, var(--space-purple), #9d6ef5);
    border-color: transparent;
    color: #fff;
    box-shadow: 0 4px 16px rgba(112, 66, 248, 0.4);
}

.portfolio-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 2rem 5rem;
    transition: opacity 0.3s;
}

.portfolio-grid.loading { opacity: 0.4; pointer-events: none; }

.port-card {
    position: relative;
    overflow: hidden;
    padding: 1.75rem;
    cursor: default;
    transition: opacity 0.4s, transform 0.4s;
}

.port-card.hidden { opacity: 0; transform: scale(0.95); pointer-events: none; }

.port-thumb {
    width: 100%;
    height: 180px;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 1.25rem;
    background: rgba(112, 66, 248, 0.08);
    border: 1px solid var(--space-border);
}

.port-thumb img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
}

.port-card:hover .port-thumb img { transform: scale(1.05); }

.port-cat {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: var(--space-cyan);
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-bottom: 0.5rem;
}

.port-title {
    font-family: 'Syne', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--space-white);
    margin-bottom: 0.65rem;
    text-decoration: none;
    display: block;
    transition: color 0.2s;
}

.port-card:hover .port-title { color: var(--space-violet); }

.port-desc {
    font-size: 0.88rem;
    line-height: 1.6;
    color: var(--space-muted);
    margin-bottom: 1rem;
}

.port-tech {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    margin-bottom: 1.2rem;
}

.port-actions {
    display: flex;
    gap: 0.75rem;
    align-items: center;
}

.port-link {
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--space-muted);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.4rem 0.9rem;
    border-radius: 50px;
    border: 1px solid var(--space-border);
    transition: border-color 0.2s, color 0.2s;
}

.port-link:hover {
    border-color: rgba(112, 66, 248, 0.5);
    color: var(--space-violet);
}

.port-link.primary {
    background: rgba(112, 66, 248, 0.12);
    border-color: rgba(112, 66, 248, 0.35);
    color: var(--space-violet);
}

#no-results {
    display: none;
    text-align: center;
    padding: 4rem;
    color: var(--space-muted);
    font-family: 'JetBrains Mono', monospace;
    grid-column: 1 / -1;
}

.loading-spinner {
    display: none;
    justify-content: center;
    padding: 3rem;
}

.spinner {
    width: 32px; height: 32px;
    border: 2px solid var(--space-border);
    border-top-color: var(--space-purple);
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
}

@keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush

@section('content')

<div class="portfolio-hero">
    <div class="section-tag">// portfolio</div>
    <h1 class="section-title">My <span>Work</span></h1>
    <p style="color: var(--space-muted); margin-top: 1rem; line-height: 1.7;">
        Web applications, tools, and systems built with real-world scalability in mind.
    </p>
</div>

{{-- Category Filter --}}
<div class="filter-bar" id="filterBar">
    <button class="filter-btn {{ $activeSlug === 'all' ? 'active' : '' }}" data-slug="all">
        All
    </button>
    @foreach($categories as $cat)
        <button class="filter-btn {{ $activeSlug === $cat->slug ? 'active' : '' }}" data-slug="{{ $cat->slug }}">
            {{ $cat->name }}
            <sup style="font-size: 0.6rem; opacity: 0.7;">{{ $cat->published_portfolios_count }}</sup>
        </button>
    @endforeach
</div>

<div class="loading-spinner" id="loadingSpinner">
    <div class="spinner"></div>
</div>

<div class="portfolio-grid" id="portfolioGrid">
    @forelse($portfolios as $project)
    <div class="glass-card port-card" data-category="{{ $project->category->slug ?? '' }}">
        @if($project->thumbnail_image)
        <div class="port-thumb">
            <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}" loading="lazy">
        </div>
        @endif

        <div class="port-cat">{{ $project->category->name ?? 'Project' }}</div>

        <a href="{{ route('portfolio.show', $project->slug) }}" class="port-title">
            {{ $project->title }}
        </a>

        <p class="port-desc">{{ Str::limit($project->description, 120) }}</p>

        @if($project->tech_badges)
        <div class="port-tech">
            @foreach(array_slice($project->tech_badges, 0, 4) as $tech)
                <span class="tech-badge">{{ $tech }}</span>
            @endforeach
        </div>
        @endif

        <div class="port-actions">
            <a href="{{ route('portfolio.show', $project->slug) }}" class="port-link primary">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                View
            </a>
            @if($project->github_url)
            <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="port-link">
                GitHub
            </a>
            @endif
            @if($project->project_url)
            <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="port-link">
                Live ↗
            </a>
            @endif
        </div>
    </div>
    @empty
    <div id="no-results" style="display: block;">
        <p>// no projects found</p>
    </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($portfolios->hasPages())
<div style="display: flex; justify-content: center; padding: 2rem; gap: 0.5rem;">
    {{ $portfolios->links() }}
</div>
@endif

@endsection

@push('scripts')
<script>
(function () {
    const filterBar   = document.getElementById('filterBar');
    const grid        = document.getElementById('portfolioGrid');
    const spinner     = document.getElementById('loadingSpinner');
    const FILTER_URL  = '/api/v1/portfolio/filter';

    filterBar.addEventListener('click', async (e) => {
        const btn = e.target.closest('.filter-btn');
        if (!btn) return;

        const slug = btn.dataset.slug;

        // Update active button
        filterBar.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // Update URL without reload
        const url = new URL(window.location);
        url.searchParams.set('category', slug);
        history.pushState({}, '', url);

        // Fetch
        grid.classList.add('loading');
        spinner.style.display = 'flex';

        try {
            const res  = await fetch(`${FILTER_URL}?category=${slug}`);
            const json = await res.json();
            renderProjects(json.data);
        } catch (err) {
            console.error(err);
        } finally {
            grid.classList.remove('loading');
            spinner.style.display = 'none';
        }
    });

    function renderProjects(items) {
        if (!items.length) {
            grid.innerHTML = `<div style="text-align:center;padding:4rem;color:var(--space-muted);font-family:'JetBrains Mono',monospace;grid-column:1/-1">// no projects found</div>`;
            return;
        }

        grid.innerHTML = items.map(p => `
            <div class="glass-card port-card" style="opacity:0;transform:translateY(16px);transition:opacity 0.4s,transform 0.4s">
                <div class="port-cat">${p.category}</div>
                <a href="${p.url}" class="port-title">${p.title}</a>
                <p class="port-desc">${p.description}</p>
                <div class="port-tech">
                    ${(p.technologies || []).slice(0, 4).map(t => `<span class="tech-badge">${t}</span>`).join('')}
                </div>
                <div class="port-actions">
                    <a href="${p.url}" class="port-link primary">View</a>
                    ${p.github_url ? `<a href="${p.github_url}" target="_blank" rel="noopener" class="port-link">GitHub</a>` : ''}
                    ${p.project_url ? `<a href="${p.project_url}" target="_blank" rel="noopener" class="port-link">Live ↗</a>` : ''}
                </div>
            </div>
        `).join('');

        // Staggered entrance
        requestAnimationFrame(() => {
            grid.querySelectorAll('.port-card').forEach((card, i) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, i * 60);
            });
        });
    }
}());
</script>
@endpush