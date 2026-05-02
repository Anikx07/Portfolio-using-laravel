@extends('layouts.app')
@section('title', 'Skills – Emran Bhuiyan')

@push('styles')
<style>
.skills-wrap {
    max-width: 1000px;
    margin: 0 auto;
    padding: 4rem 2rem 6rem;
}

.skills-hero {
    text-align: center;
    margin-bottom: 4rem;
}

.skills-hero p {
    color: var(--space-muted);
    margin-top: 1rem;
    max-width: 500px;
    margin-inline: auto;
    line-height: 1.7;
}

.skill-group {
    margin-bottom: 3.5rem;
}

.group-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.75rem;
}

.group-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    background: rgba(112, 66, 248, 0.12);
    border: 1px solid var(--space-border);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
}

.group-title {
    font-family: 'Syne', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--space-white);
}

.group-count {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.7rem;
    color: var(--space-muted);
    margin-left: auto;
}

.skills-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
}

.skill-card {
    padding: 1.25rem 1.5rem;
    border-radius: 12px;
    background: rgba(255,255,255,0.025);
    border: 1px solid var(--space-border);
    transition: border-color 0.25s, transform 0.25s;
}

.skill-card:hover {
    border-color: rgba(112, 66, 248, 0.4);
    transform: translateY(-3px);
}

.skill-name {
    font-size: 0.92rem;
    font-weight: 600;
    color: var(--space-white);
    margin-bottom: 0.75rem;
}

.skill-bar-bg {
    height: 4px;
    background: rgba(255,255,255,0.07);
    border-radius: 2px;
    overflow: hidden;
}

.skill-bar-fill {
    height: 100%;
    border-radius: 2px;
    background: linear-gradient(90deg, var(--space-purple), var(--space-cyan));
    width: 0%;
    transition: width 1s ease;
}

.skill-pct {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: var(--space-muted);
    margin-top: 0.4rem;
    text-align: right;
}

.group-divider {
    height: 1px;
    background: var(--space-border);
    margin: 3rem 0;
}
</style>
@endpush

@section('content')

<div class="skills-wrap">
    <div class="skills-hero">
        <div class="section-tag">// skills</div>
        <h1 class="section-title">Technical <span>Expertise</span></h1>
        <p>Tools, languages, and platforms I work with on a daily basis — from frontend to cloud infrastructure.</p>
    </div>

    @php
    $groupIcons = [
        'Frontend'                => '🎨',
        'Backend'                 => '⚙️',
        'Database'                => '🗄️',
        'Cloud & Data Engineering'=> '☁️',
        'Tools & Platforms'       => '🛠️',
        'Networking & Systems'    => '🌐',
    ];
    @endphp

    @foreach($skillGroups as $category => $skills)
    <div class="skill-group">
        <div class="group-header">
            <div class="group-icon">{{ $groupIcons[$category] ?? '💡' }}</div>
            <div class="group-title">{{ $category }}</div>
            <div class="group-count">{{ $skills->count() }} skills</div>
        </div>

        <div class="skills-grid">
            @foreach($skills as $skill)
            <div class="skill-card" data-proficiency="{{ $skill->proficiency }}">
                <div class="skill-name">{{ $skill->name }}</div>
                <div class="skill-bar-bg">
                    <div class="skill-bar-fill" style="width: 0%"></div>
                </div>
                <div class="skill-pct">{{ $skill->proficiency }}%</div>
            </div>
            @endforeach
        </div>
    </div>

    @if(!$loop->last)
    <div class="group-divider"></div>
    @endif
    @endforeach
</div>

@endsection

@push('scripts')
<script>
// Animate bars when they enter the viewport
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const bar = entry.target.querySelector('.skill-bar-fill');
            const pct = entry.target.dataset.proficiency;
            if (bar) bar.style.width = pct + '%';
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.2 });

document.querySelectorAll('.skill-card').forEach(el => observer.observe(el));
</script>
@endpush