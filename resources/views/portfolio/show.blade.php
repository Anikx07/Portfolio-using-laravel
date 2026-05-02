@extends('layouts.app')
@section('title', $portfolio->title . ' – Portfolio')

@push('styles')
<style>
.detail-wrap {
    max-width: 960px;
    margin: 0 auto;
    padding: 3rem 2rem 5rem;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.85rem;
    color: var(--space-muted);
    text-decoration: none;
    margin-bottom: 2.5rem;
    transition: color 0.2s;
}

.back-link:hover { color: var(--space-white); }

.detail-header { margin-bottom: 2.5rem; }

.detail-cat {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.75rem;
    color: var(--space-cyan);
    letter-spacing: 0.15em;
    text-transform: uppercase;
    margin-bottom: 0.75rem;
}

.detail-title {
    font-family: 'Syne', sans-serif;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.15;
    margin-bottom: 1.25rem;
}

.detail-meta {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
    margin-bottom: 2rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: var(--space-muted);
}

.meta-item span { color: var(--space-white); }

.detail-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 2.5rem;
}

.detail-thumb {
    width: 100%;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid var(--space-border);
    margin-bottom: 3rem;
    background: rgba(112, 66, 248, 0.06);
    max-height: 480px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.detail-thumb img {
    width: 100%;
    object-fit: cover;
    max-height: 480px;
}

.detail-body {
    display: grid;
    grid-template-columns: 1fr 280px;
    gap: 3rem;
    align-items: start;
}

.detail-description {
    font-size: 1.0rem;
    line-height: 1.8;
    color: rgba(232, 232, 240, 0.8);
}

.detail-description h1,
.detail-description h2,
.detail-description h3 {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    margin: 1.5rem 0 0.75rem;
    color: var(--space-white);
}

.detail-sidebar .sidebar-block {
    padding: 1.5rem;
    border-radius: 12px;
    background: rgba(255,255,255,0.03);
    border: 1px solid var(--space-border);
    margin-bottom: 1.25rem;
}

.sidebar-label {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: var(--space-muted);
    letter-spacing: 0.15em;
    text-transform: uppercase;
    margin-bottom: 1rem;
}

.tech-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
}

/* Related projects */
.related-section {
    max-width: 960px;
    margin: 3rem auto;
    padding: 0 2rem 4rem;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.25rem;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .detail-body { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

<div class="detail-wrap">
    <a href="{{ route('portfolio.index') }}" class="back-link">
        ← Back to Portfolio
    </a>

    <div class="detail-header">
        <div class="detail-cat">{{ $portfolio->category->name ?? 'Project' }}</div>
        <h1 class="detail-title">{{ $portfolio->title }}</h1>

        <div class="detail-meta">
            <div class="meta-item">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span>{{ $portfolio->created_at->format('M Y') }}</span>
            </div>
            <div class="meta-item">
                Type: <span>{{ $portfolio->project_type }}</span>
            </div>
        </div>

        <div class="detail-actions">
            @if($portfolio->project_url)
            <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener" class="btn-primary">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15,3 21,3 21,9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                Live Demo
            </a>
            @endif
            @if($portfolio->github_url)
            <a href="{{ $portfolio->github_url }}" target="_blank" rel="noopener" class="btn-outline">
                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                GitHub
            </a>
            @endif
        </div>
    </div>

    @if($portfolio->thumbnail_image)
    <div class="detail-thumb">
        <img src="{{ $portfolio->thumbnail_url }}" alt="{{ $portfolio->title }}">
    </div>
    @endif

    <div class="detail-body">
        <div class="detail-description">
            {!! nl2br(e($portfolio->full_description ?? $portfolio->description)) !!}
        </div>

        <aside class="detail-sidebar">
            @if($portfolio->tech_badges)
            <div class="sidebar-block">
                <div class="sidebar-label">Technologies</div>
                <div class="tech-list">
                    @foreach($portfolio->tech_badges as $tech)
                        <span class="tech-badge">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="sidebar-block">
                <div class="sidebar-label">Project Info</div>
                <div style="font-size: 0.85rem; color: var(--space-muted); line-height: 2;">
                    <div>Type: <span style="color: var(--space-white);">{{ $portfolio->project_type }}</span></div>
                    <div>Category: <span style="color: var(--space-white);">{{ $portfolio->category->name ?? '—' }}</span></div>
                    <div>Status: <span style="color: #4ade80;">Published</span></div>
                    <div>Year: <span style="color: var(--space-white);">{{ $portfolio->created_at->format('Y') }}</span></div>
                </div>
            </div>
        </aside>
    </div>
</div>

@if($related->count())
<div class="related-section">
    <div class="glow-divider"></div>
    <div class="section-tag">// related_work</div>
    <h2 class="section-title" style="font-size: 1.75rem;">More <span>Projects</span></h2>

    <div class="related-grid">
        @foreach($related as $rel)
        <div class="glass-card" style="padding: 1.5rem;">
            <div class="port-cat" style="font-family:'JetBrains Mono',monospace;font-size:0.68rem;color:var(--space-cyan);text-transform:uppercase;letter-spacing:.12em;margin-bottom:.5rem;">
                {{ $rel->category->name ?? '' }}
            </div>
            <a href="{{ route('portfolio.show', $rel->slug) }}"
               style="font-family:'Syne',sans-serif;font-weight:700;font-size:1.05rem;color:var(--space-white);text-decoration:none;display:block;margin-bottom:.5rem;transition:color .2s;"
               onmouseover="this.style.color='var(--space-violet)'"
               onmouseout="this.style.color='var(--space-white)'">
                {{ $rel->title }}
            </a>
            <p style="font-size:.85rem;color:var(--space-muted);line-height:1.6;">
                {{ Str::limit($rel->description, 90) }}
            </p>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection