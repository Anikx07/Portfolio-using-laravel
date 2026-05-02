@extends('layouts.app')
@section('title', 'About – Emran Bhuiyan')

@push('styles')
<style>
.about-wrap {
    max-width: 1000px;
    margin: 0 auto;
    padding: 4rem 2rem 6rem;
}

.about-grid {
    display: grid;
    grid-template-columns: 1fr 1.6fr;
    gap: 5rem;
    align-items: start;
    margin-bottom: 5rem;
}

.about-avatar-wrap {
    position: sticky;
    top: 100px;
}

.avatar-box {
    width: 100%;
    aspect-ratio: 1;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(112,66,248,0.15), rgba(0,212,255,0.1));
    border: 1px solid var(--space-border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Syne', sans-serif;
    font-size: 5rem;
    font-weight: 800;
    overflow: hidden;
    margin-bottom: 1.5rem;
}

.avatar-box span {
    background: linear-gradient(135deg, var(--space-violet), var(--space-cyan));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.quick-facts {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.fact-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.85rem;
    padding: 0.65rem 1rem;
    border-radius: 10px;
    background: rgba(255,255,255,0.025);
    border: 1px solid var(--space-border);
}

.fact-row .fact-icon { color: var(--space-violet); flex-shrink: 0; }
.fact-row .fact-label { color: var(--space-muted); margin-right: auto; }
.fact-row .fact-value { color: var(--space-white); font-weight: 500; }

/* About text */
.about-text .section-tag { margin-bottom: 0.75rem; }

.about-bio {
    font-size: 1.0rem;
    line-height: 1.8;
    color: rgba(232,232,240,0.75);
    margin: 1.5rem 0 2.5rem;
}

.about-bio p { margin-bottom: 1.2rem; }

/* Education */
.edu-card {
    padding: 1.5rem;
    border-radius: 14px;
    background: rgba(255,255,255,0.025);
    border: 1px solid var(--space-border);
    margin-bottom: 1.25rem;
    transition: border-color 0.25s;
}

.edu-card:hover { border-color: rgba(112,66,248,0.4); }

.edu-degree {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 1.05rem;
    color: var(--space-white);
    margin-bottom: 0.3rem;
}

.edu-inst {
    font-size: 0.88rem;
    color: var(--space-violet);
    margin-bottom: 0.4rem;
}

.edu-year {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.72rem;
    color: var(--space-muted);
    letter-spacing: 0.1em;
}

/* Cert badge */
.cert-card {
    padding: 1.25rem 1.5rem;
    border-radius: 12px;
    background: rgba(0, 212, 255, 0.05);
    border: 1px solid rgba(0, 212, 255, 0.2);
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
    text-decoration: none;
    transition: border-color 0.2s;
}

.cert-card:hover { border-color: rgba(0, 212, 255, 0.45); }

.cert-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    background: rgba(0, 212, 255, 0.1);
    display: flex; align-items: center; justify-content: center;
    color: var(--space-cyan);
    font-size: 1.1rem;
    flex-shrink: 0;
}

.cert-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--space-white);
    margin-bottom: 0.2rem;
}

.cert-meta {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: var(--space-muted);
}

/* Section blocks */
.about-section-block {
    margin-bottom: 3.5rem;
}

.about-section-title {
    font-family: 'Syne', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--space-white);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.about-section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--space-border);
}

@media (max-width: 768px) {
    .about-grid { grid-template-columns: 1fr; gap: 2.5rem; }
    .about-avatar-wrap { position: static; }
    .avatar-box { max-width: 220px; margin-inline: auto; }
}
</style>
@endpush

@section('content')

<div class="about-wrap">
    <div class="about-grid">

        {{-- Left: Avatar + quick facts --}}
        <div class="about-avatar-wrap">
            <div class="avatar-box">
                <span>EB</span>
            </div>

            <div class="quick-facts">
                <div class="fact-row">
                    <span class="fact-icon">📍</span>
                    <span class="fact-label">Location</span>
                    <span class="fact-value">Bhairab, BD</span>
                </div>
                <div class="fact-row">
                    <span class="fact-icon">💼</span>
                    <span class="fact-label">Status</span>
                    <span class="fact-value" style="color:#4ade80;">Available</span>
                </div>
                <div class="fact-row">
                    <span class="fact-icon">🎓</span>
                    <span class="fact-label">Degree</span>
                    <span class="fact-value">BSc CSE</span>
                </div>
                <div class="fact-row">
                    <span class="fact-icon">⚡</span>
                    <span class="fact-label">Stack</span>
                    <span class="fact-value">Laravel</span>
                </div>
                <div class="fact-row">
                    <span class="fact-icon">🌐</span>
                    <span class="fact-label">Remote</span>
                    <span class="fact-value">Open to it</span>
                </div>
            </div>

            <div style="margin-top: 1.75rem;">
                <a href="{{ route('contact.index') }}" class="btn-primary" style="width:100%; justify-content:center;">
                    Hire Me
                </a>
            </div>
        </div>

        {{-- Right: Bio + details --}}
        <div class="about-text">
            <div class="section-tag">// about_me</div>
            <h1 class="section-title">Building the <span>Web</span></h1>

            <div class="about-bio">
                <p>
                    I'm <strong style="color:var(--space-white);">Emran Bhuiyan</strong>, a Full Stack Laravel Developer
                    based in Bhairab, Bangladesh. I specialize in building scalable, production-ready web applications
                    using Laravel, Filament, Livewire, and modern frontend tooling.
                </p>
                <p>
                    With a BSc in Computer Science &amp; Engineering and an official Laravel/PHP certificate from
                    IIT Jahangirnagar University under the Bangladesh Government ICT Division EDGE Project,
                    I combine academic grounding with hands-on production deployment experience.
                </p>
                <p>
                    Beyond the web, I'm passionate about hardware projects (Arduino/robotics), Android/PWA development,
                    and cloud infrastructure — always curious about how things work at every layer of the stack.
                </p>
            </div>

            {{-- Education --}}
            <div class="about-section-block">
                <div class="about-section-title">Education</div>

                <div class="edu-card">
                    <div class="edu-degree">BSc in Computer Science &amp; Engineering</div>
                    <div class="edu-inst">Your University Name</div>
                    <div class="edu-year">2020 – 2024</div>
                </div>

                <div class="edu-card">
                    <div class="edu-degree">Laravel / PHP Development Certificate</div>
                    <div class="edu-inst">IIT Jahangirnagar University · ICT Division EDGE Project</div>
                    <div class="edu-year">Sep – Dec 2024 · 80 hours · Issued Feb 2025</div>
                </div>
            </div>

            {{-- Certifications --}}
            <div class="about-section-block">
                <div class="about-section-title">Certifications</div>

                <div class="cert-card">
                    <div class="cert-icon">🏅</div>
                    <div>
                        <div class="cert-title">Laravel &amp; PHP Development</div>
                        <div class="cert-meta">IIT Jahangirnagar · Bangladesh ICT Division · Feb 2025</div>
                    </div>
                </div>
            </div>

            {{-- Career Objective --}}
            <div class="about-section-block">
                <div class="about-section-title">Career Objective</div>
                <p style="font-size:0.95rem;line-height:1.8;color:rgba(232,232,240,0.7);">
                    I'm actively pursuing freelance work on Fiverr and Upwork, as well as remote full-time
                    or contract opportunities. My goal is to contribute to impactful projects while continuing
                    to grow as an engineer — eventually exploring a Master's degree abroad.
                </p>
            </div>

            {{-- CTA links --}}
            <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                <a href="{{ route('portfolio.index') }}" class="btn-primary">View My Work</a>
                <a href="{{ route('skills') }}" class="btn-outline">See My Skills</a>
            </div>
        </div>
    </div>
</div>

@endsection