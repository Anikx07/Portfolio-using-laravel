@extends('layouts.app')
@section('title', 'Publications – Emran Bhuiyan')

@push('styles')
<style>
.pub-wrap {
    max-width: 860px;
    margin: 0 auto;
    padding: 4rem 2rem 6rem;
}

.pub-hero {
    text-align: center;
    margin-bottom: 4rem;
}

.pub-hero p {
    color: var(--space-muted);
    margin-top: 1rem;
    max-width: 480px;
    margin-inline: auto;
    line-height: 1.7;
}

.pub-card {
    padding: 2rem;
    border-radius: 16px;
    background: rgba(255,255,255,0.025);
    border: 1px solid var(--space-border);
    margin-bottom: 1.5rem;
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 1.5rem;
    align-items: start;
    transition: border-color 0.25s, transform 0.25s;
}

.pub-card:hover {
    border-color: rgba(112, 66, 248, 0.4);
    transform: translateX(4px);
}

.pub-year-badge {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--space-cyan);
    background: rgba(0, 212, 255, 0.08);
    border: 1px solid rgba(0, 212, 255, 0.2);
    border-radius: 8px;
    padding: 0.4rem 0.75rem;
    text-align: center;
    white-space: nowrap;
    margin-top: 0.15rem;
}

.pub-type-tag {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.65rem;
    color: var(--space-violet);
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-bottom: 0.4rem;
}

.pub-title {
    font-family: 'Syne', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--space-white);
    margin-bottom: 0.4rem;
    text-decoration: none;
    display: block;
    transition: color 0.2s;
}

.pub-title:hover { color: var(--space-violet); }
.pub-title[href="#"] { cursor: default; }

.pub-inst {
    font-size: 0.85rem;
    color: var(--space-muted);
    margin-bottom: 0.75rem;
}

.pub-desc {
    font-size: 0.9rem;
    line-height: 1.65;
    color: rgba(232,232,240,0.65);
}

.pub-link-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.78rem;
    font-weight: 500;
    color: var(--space-cyan);
    text-decoration: none;
    margin-top: 1rem;
    transition: opacity 0.2s;
}

.pub-link-btn:hover { opacity: 0.75; }

.empty-state {
    text-align: center;
    padding: 5rem 2rem;
    color: var(--space-muted);
    font-family: 'JetBrains Mono', monospace;
}
</style>
@endpush

@section('content')

<div class="pub-wrap">
    <div class="pub-hero">
        <div class="section-tag">// publications</div>
        <h1 class="section-title">Research &amp; <span>Writing</span></h1>
        <p>Academic work, thesis research, and technical articles.</p>
    </div>

    @forelse($publications as $pub)
    <div class="pub-card">
        <div class="pub-year-badge">{{ $pub->year }}</div>
        <div>
            <div class="pub-type-tag">{{ $pub->type }}</div>
            @if($pub->link)
                <a href="{{ $pub->link }}" target="_blank" rel="noopener" class="pub-title">
                    {{ $pub->title }}
                </a>
            @else
                <span class="pub-title" href="#">{{ $pub->title }}</span>
            @endif

            @if($pub->institution)
                <div class="pub-inst">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:.3rem"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    {{ $pub->institution }}
                </div>
            @endif

            @if($pub->description)
                <p class="pub-desc">{{ $pub->description }}</p>
            @endif

            @if($pub->link)
                <a href="{{ $pub->link }}" target="_blank" rel="noopener" class="pub-link-btn">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15,3 21,3 21,9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    View Publication
                </a>
            @endif
        </div>
    </div>

    @empty
    <div class="empty-state">
        <p>// no publications yet</p>
        <p style="margin-top:.75rem;font-size:.8rem;">Check back soon.</p>
    </div>
    @endforelse
</div>

@endsection