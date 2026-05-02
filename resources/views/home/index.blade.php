@extends('layouts.app')
@section('title', 'Emran Bhuiyan – Full Stack Laravel Developer')

@push('styles')
<style>
/* ── Hero ──────────────────────────────────────────────── */
.hero {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    padding: 6rem 2rem 4rem;
    position: relative;
    overflow: hidden; /* keeps video clipped inside */
}

/* ── Video background ──────────────────────────────────── */
.hero-video-bg {
    position: absolute;
    inset: 0;
    z-index: 0;
    pointer-events: none;
}

.hero-video-bg video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity:100;        /* subtle — adjust 0.1–0.3 to taste */
}

/* dark gradient overlay so text stays readable */
.hero-video-bg::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(5, 5, 27, 0.55) 0%,
        rgba(10, 10, 51, 0.35) 50%,
        rgba(8, 8, 20, 0.75) 100%
    );
}

/* everything inside hero must sit above video */
.hero-inner {
    position: relative;
    z-index: 1;
    max-width: 1100px;
    margin: 0 auto;
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 4rem;
}

.hero-tag {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.78rem;
    color: var(--space-cyan);
    letter-spacing: 0.18em;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-bottom: 1.25rem;
    opacity: 0;
    animation: fadeUp 0.7s ease forwards 0.2s;
}

.hero-tag::before {
    content: '';
    display: inline-block;
    width: 28px;
    height: 1px;
    background: var(--space-cyan);
}

.hero-name {
    font-family: 'Syne', sans-serif;
    font-size: clamp(3rem, 6vw, 5rem);
    font-weight: 800;
    line-height: 1.0;
    letter-spacing: -0.04em;
    margin-bottom: 0.5rem;
    opacity: 0;
    animation: fadeUp 0.7s ease forwards 0.35s;
}

.hero-name .gradient-text {
    background: linear-gradient(135deg, var(--space-violet) 30%, var(--space-cyan) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-title {
    font-size: 1.2rem;
    font-weight: 500;
    color: var(--space-muted);
    margin-bottom: 1.5rem;
    opacity: 0;
    animation: fadeUp 0.7s ease forwards 0.5s;
}

.hero-title span { color: var(--space-violet); font-weight: 600; }

.hero-desc {
    font-size: 1.05rem;
    line-height: 1.7;
    color: rgba(232, 232, 240, 0.7);
    max-width: 480px;
    margin-bottom: 2.5rem;
    opacity: 0;
    animation: fadeUp 0.7s ease forwards 0.65s;
}

.hero-cta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 3rem;
    opacity: 0;
    animation: fadeUp 0.7s ease forwards 0.8s;
}

.hero-socials {
    display: flex;
    gap: 1.25rem;
    opacity: 0;
    animation: fadeUp 0.7s ease forwards 0.95s;
}

.hero-socials a {
    width: 40px; height: 40px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--space-border);
    color: var(--space-muted);
    text-decoration: none;
    font-size: 1rem;
    transition: border-color 0.2s, color 0.2s, background 0.2s;
}

.hero-socials a:hover {
    border-color: var(--space-purple);
    color: var(--space-white);
    background: rgba(112, 66, 248, 0.15);
}

/* Floating 3D card / visual right side */
.hero-visual {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    animation: fadeIn 1.2s ease forwards 0.8s;
}

.orbit-container {
    position: relative;
    width: 360px;
    height: 360px;
}

.orbit-ring {
    position: absolute;
    border-radius: 50%;
    border: 1px solid;
    animation: spin linear infinite;
}

.orbit-ring:nth-child(1) {
    inset: 0;
    border-color: rgba(112, 66, 248, 0.2);
    animation-duration: 20s;
}

.orbit-ring:nth-child(2) {
    inset: 30px;
    border-color: rgba(0, 212, 255, 0.15);
    animation-duration: 14s;
    animation-direction: reverse;
}

.orbit-ring:nth-child(3) {
    inset: 70px;
    border-color: rgba(180, 155, 255, 0.12);
    animation-duration: 9s;
}

.orbit-dot {
    position: absolute;
    top: -5px;
    left: 50%;
    transform: translateX(-50%);
    width: 10px; height: 10px;
    border-radius: 50%;
}

.orbit-ring:nth-child(1) .orbit-dot { background: var(--space-purple); box-shadow: 0 0 10px var(--space-purple); }
.orbit-ring:nth-child(2) .orbit-dot { background: var(--space-cyan);   box-shadow: 0 0 10px var(--space-cyan); }
.orbit-ring:nth-child(3) .orbit-dot { background: var(--space-violet); box-shadow: 0 0 10px var(--space-violet); }

.orbit-center {
    position: absolute;
    inset: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(112, 66, 248, 0.2), rgba(0, 212, 255, 0.15));
    border: 1px solid rgba(112, 66, 248, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 1.6rem;
    background-clip: text;
    backdrop-filter: blur(8px);
}

.orbit-center span {
    background: linear-gradient(135deg, var(--space-violet), var(--space-cyan));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.float-pill {
    position: absolute;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.7rem;
    padding: 0.3rem 0.8rem;
    border-radius: 50px;
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--space-border);
    color: var(--space-violet);
    white-space: nowrap;
    animation: floatY 3s ease-in-out infinite;
}

.float-pill:nth-child(5)  { top: 5%;   left: -5%;  animation-delay: 0s; }
.float-pill:nth-child(6)  { top: 18%;  right: -8%; animation-delay: 0.4s; }
.float-pill:nth-child(7)  { bottom: 15%; left: -10%; animation-delay: 0.8s; }
.float-pill:nth-child(8)  { bottom: 5%; right: -5%; animation-delay: 1.2s; }

/* ── Stats bar ──────────────────────────────────────────── */
.stats-bar {
    display: flex;
    gap: 2.5rem;
    flex-wrap: wrap;
    margin-top: 4rem;
    padding-top: 3rem;
    border-top: 1px solid var(--space-border);
}

.stat-item .num {
    font-family: 'Syne', sans-serif;
    font-size: 2.2rem;
    font-weight: 800;
    background: linear-gradient(135deg, var(--space-violet), var(--space-cyan));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
}

.stat-item .label {
    font-size: 0.8rem;
    color: var(--space-muted);
    margin-top: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

/* ── Featured Projects ──────────────────────────────────── */
.projects-section {
    padding: 5rem 2rem;
    max-width: 1100px;
    margin: 0 auto;
}

.project-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
    margin-top: 3rem;
}

.project-card {
    position: relative;
    overflow: hidden;
    padding: 1.75rem;
}

.project-card .proj-category {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: var(--space-cyan);
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-bottom: 0.75rem;
}

.project-card .proj-title {
    font-family: 'Syne', sans-serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--space-white);
    margin-bottom: 0.75rem;
    text-decoration: none;
    display: block;
    transition: color 0.2s;
}

.project-card:hover .proj-title { color: var(--space-violet); }

.project-card .proj-desc {
    font-size: 0.9rem;
    line-height: 1.65;
    color: var(--space-muted);
    margin-bottom: 1.25rem;
}

.project-card .proj-tech {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    margin-bottom: 1.25rem;
}

.project-card .proj-links {
    display: flex;
    gap: 0.75rem;
}

.proj-link {
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--space-muted);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    transition: color 0.2s;
}

.proj-link:hover { color: var(--space-cyan); }

/* ── Animations ─────────────────────────────────────────── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}

@keyframes floatY {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-8px); }
}

@media (max-width: 900px) {
    .hero-inner { grid-template-columns: 1fr; text-align: center; }
    .hero-desc  { max-width: 100%; }
    .hero-cta, .hero-socials { justify-content: center; }
    .hero-visual { display: none; }
    .stats-bar { justify-content: center; }
}
</style>
@endpush

@section('content')

{{-- ── HERO ──────────────────────────────────────────────────────────────── --}}
<section class="hero">

    {{-- VIDEO BACKGROUND --}}
    {{--
        HOW TO USE:
        1. Put your video file in:  public/videos/hero-bg.mp4
           (also add hero-bg.webm for better browser support)
        2. That's it. The video plays automatically, muted, looped.
        3. Adjust opacity in .hero-video-bg video { opacity: 0.18; } above.

        FREE VIDEO SOURCES:
        - https://www.pexels.com/videos/  (search: code, abstract, dark, network)
        - https://mixkit.co/free-stock-video/
        - https://coverr.co/
        Pick a dark/abstract one — avoid anything too busy.
    --}}
    <div class="hero-video-bg">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('videos/hero-bg.webm') }}" type="video/webm">
            <source src="{{ asset('videos/hero-bg.mp4') }}"  type="video/mp4">
            {{-- If no video file exists, nothing breaks — section just shows normal background --}}
        </video>
    </div>

    <div class="hero-inner">
        <div class="hero-text">
            <div class="hero-tag">Available for freelance &amp; remote work</div>

            <h1 class="hero-name">
                Hi, I'm<br>
                <span class="gradient-text">Emran Bhuiyan</span>
            </h1>

            <p class="hero-title">
                <span>Full Stack</span> Laravel Developer
            </p>

            <p class="hero-desc">
                Building scalable, production-ready web applications with Laravel,
                Filament &amp; modern tooling.
                crafting digital experiences that matter.
            </p>

            <div class="hero-cta">
                <a href="{{ route('portfolio.index') }}" class="btn-primary">
                    View My Work
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('contact.index') }}" class="btn-outline">
                    Get In Touch
                </a>
            </div>

            <div class="hero-socials">
                <a href="https://github.com/" target="_blank" rel="noopener" title="GitHub">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                </a>
                <a href="https://linkedin.com/" target="_blank" rel="noopener" title="LinkedIn">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
                <a href="mailto:emran@example.com" title="Email">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </a>
            </div>

            <div class="stats-bar">
                <div class="stat-item">
                    <div class="num">1+</div>
                    <div class="label">Years Experience</div>
                </div>
                <div class="stat-item">
                    <div class="num">10+</div>
                    <div class="label">Projects Built</div>
                </div>
                <div class="stat-item">
                    <div class="num">Laravel</div>
                    <div class="label">Core Stack</div>
                </div>
                <div class="stat-item">
                    <div class="num">100%</div>
                    <div class="label">Committed</div>
                </div>
            </div>
        </div>

        {{-- Orbit Visual --}}
        <div class="hero-visual">
            <div class="orbit-container">
                <div class="orbit-ring"><div class="orbit-dot"></div></div>
                <div class="orbit-ring"><div class="orbit-dot"></div></div>
                <div class="orbit-ring"><div class="orbit-dot"></div></div>
                <div class="orbit-center"><span>EB</span></div>
                <div class="float-pill">Laravel</div>
                <div class="float-pill">Filament</div>
                <div class="float-pill">MySQL</div>
                <div class="float-pill">Tailwind</div>
            </div>
        </div>
    </div>
</section>

<div class="glow-divider" style="max-width: 1100px; margin: 0 auto;"></div>

{{-- ── FEATURED PROJECTS ──────────────────────────────────────────────────── --}}
@if($featuredProjects->count())
<section class="projects-section">
    <div style="max-width: 600px;">
        <div class="section-tag">// featured_work</div>
        <h2 class="section-title">Selected <span>Projects</span></h2>
        <p style="color: var(--space-muted); margin-top: 1rem; line-height: 1.7;">
            A snapshot of recent work — web apps, tools, and systems built with modern Laravel architecture.
        </p>
    </div>

    <div class="project-grid">
        @foreach($featuredProjects as $project)
        <div class="glass-card project-card">
            <div class="proj-category">{{ $project->category->name ?? 'Project' }}</div>
            <a href="{{ route('portfolio.show', $project->slug) }}" class="proj-title">
                {{ $project->title }}
            </a>
            <p class="proj-desc">{{ Str::limit($project->description, 110) }}</p>

            @if($project->tech_badges)
            <div class="proj-tech">
                @foreach(array_slice($project->tech_badges, 0, 4) as $tech)
                    <span class="tech-badge">{{ $tech }}</span>
                @endforeach
            </div>
            @endif

            <div class="proj-links">
                <a href="{{ route('portfolio.show', $project->slug) }}" class="proj-link">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    Details
                </a>
                @if($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="proj-link">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                    GitHub
                </a>
                @endif
                @if($project->project_url)
                <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="proj-link">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15,3 21,3 21,9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    Live
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div style="text-align: center; margin-top: 3rem;">
        <a href="{{ route('portfolio.index') }}" class="btn-outline">
            View All Projects
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endif

@endsection