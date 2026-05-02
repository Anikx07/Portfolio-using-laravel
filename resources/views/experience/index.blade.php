@extends('layouts.app')
@section('title', 'Experience – Emran Bhuiyan')

@push('styles')
<style>
.exp-wrap {
    max-width: 860px;
    margin: 0 auto;
    padding: 4rem 2rem 6rem;
}

.exp-hero {
    text-align: center;
    margin-bottom: 4rem;
}

.exp-hero p {
    color: var(--space-muted);
    margin-top: 1rem;
    max-width: 500px;
    margin-inline: auto;
    line-height: 1.7;
}

/* Type groups */
.exp-type-group { margin-bottom: 3.5rem; }

.type-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.type-icon {
    font-size: 1.2rem;
}

.type-title {
    font-family: 'Syne', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--space-white);
}

.type-line {
    flex: 1;
    height: 1px;
    background: var(--space-border);
}

/* Timeline */
.timeline { position: relative; padding-left: 2rem; }

.timeline::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 1px;
    background: linear-gradient(to bottom, var(--space-purple), transparent);
}

.timeline-item {
    position: relative;
    padding: 1.5rem 1.5rem 1.5rem 1.5rem;
    border-radius: 14px;
    background: rgba(255,255,255,0.025);
    border: 1px solid var(--space-border);
    margin-bottom: 1.25rem;
    transition: border-color 0.25s;
}

.timeline-item:hover { border-color: rgba(112, 66, 248, 0.4); }

.timeline-dot {
    position: absolute;
    left: -2.5rem;
    top: 1.75rem;
    width: 10px; height: 10px;
    border-radius: 50%;
    background: var(--space-purple);
    box-shadow: 0 0 10px var(--space-purple);
    border: 2px solid var(--space-black);
}

.exp-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 0.5rem;
    flex-wrap: wrap;
}

.exp-title {
    font-family: 'Syne', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--space-white);
}

.exp-org {
    font-size: 0.85rem;
    color: var(--space-violet);
    margin-bottom: 0.5rem;
}

.exp-date {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.72rem;
    color: var(--space-muted);
    white-space: nowrap;
    background: rgba(255,255,255,0.04);
    padding: 0.25rem 0.65rem;
    border-radius: 50px;
    border: 1px solid var(--space-border);
}

.exp-current {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: #4ade80;
    background: rgba(74, 222, 128, 0.08);
    border: 1px solid rgba(74, 222, 128, 0.25);
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
}

.exp-desc {
    font-size: 0.9rem;
    line-height: 1.7;
    color: rgba(232,232,240,0.65);
    margin-bottom: 0.75rem;
}

.exp-tech {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
}

.empty-state {
    text-align: center;
    padding: 4rem;
    color: var(--space-muted);
    font-family: 'JetBrains Mono', monospace;
}
</style>
@endpush

@section('content')

<div class="exp-wrap">
    <div class="exp-hero">
        <div class="section-tag">// experience</div>
        <h1 class="section-title">Work &amp; <span>Activities</span></h1>
        <p>Academic projects, freelance work, hardware builds, and everything in between.</p>
    </div>

    @php
    $typeIcons = [
        'Academic'          => '🎓',
        'Freelance'         => '💼',
        'Hardware / Arduino'=> '🤖',
        'Networking'        => '🌐',
        'Cloud Computing'   => '☁️',
        'Other'             => '⚡',
    ];
    @endphp

    @forelse($experiences as $type => $items)
    <div class="exp-type-group">
        <div class="type-header">
            <span class="type-icon">{{ $typeIcons[$type] ?? '⚡' }}</span>
            <span class="type-title">{{ $type }}</span>
            <div class="type-line"></div>
        </div>

        <div class="timeline">
            @foreach($items as $exp)
            <div class="timeline-item">
                <div class="timeline-dot"></div>

                <div class="exp-header">
                    <div>
                        <div class="exp-title">{{ $exp->title }}</div>
                        @if($exp->organization)
                            <div class="exp-org">{{ $exp->organization }}</div>
                        @endif
                    </div>
                    <div style="display:flex; gap:.5rem; align-items:center; flex-wrap:wrap;">
                        @if($exp->is_current)
                            <span class="exp-current">● Current</span>
                        @endif
                        @if($exp->start_date)
                            <span class="exp-date">{{ $exp->date_range }}</span>
                        @endif
                    </div>
                </div>

                @if($exp->description)
                    <p class="exp-desc">{{ $exp->description }}</p>
                @endif

                @if($exp->technologies)
                    <div class="exp-tech">
                        @foreach($exp->technologies as $tech)
                            <span class="tech-badge">{{ $tech }}</span>
                        @endforeach
                    </div>
                @endif

                @if($exp->link)
                    <a href="{{ $exp->link }}" target="_blank" rel="noopener"
                       style="display:inline-flex;align-items:center;gap:.35rem;font-size:.78rem;color:var(--space-cyan);text-decoration:none;margin-top:.75rem;">
                        View →
                    </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    @empty
    <div class="empty-state">
        <p>// no experiences added yet</p>
    </div>
    @endforelse
</div>

@endsection