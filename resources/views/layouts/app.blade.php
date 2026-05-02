<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Emran Bhuiyan – Full Stack Developer')</title>
    <meta name="description" content="@yield('meta_description', 'Full Stack Laravel Developer based in Bangladesh. Building scalable web applications with Laravel, Filament, and modern tooling.')">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Tailwind + Custom CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ── Design Tokens ─────────────────────────────────────── */
        :root {
            --space-black:   #030014;
            --space-navy:    #0a0628;
            --space-purple:  #7042f8;
            --space-violet:  #b49bff;
            --space-cyan:    #00d4ff;
            --space-white:   #e8e8f0;
            --space-muted:   #7b7b9e;
            --space-border:  rgba(112, 66, 248, 0.18);
            --glow-purple:   0 0 40px rgba(112, 66, 248, 0.35);
            --glow-cyan:     0 0 30px rgba(0, 212, 255, 0.25);
        }

        * { box-sizing: border-box; }

        html, body {
            background-color: var(--space-black);
            color: var(--space-white);
            font-family: 'Space Grotesk', sans-serif;
            overflow-x: hidden;
        }

        /* ── Star Field Canvas ──────────────────────────────────── */
        #star-canvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        /* ── Gradient Nebula BG ─────────────────────────────────── */
        .nebula-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 50% at 20% 20%, rgba(112, 66, 248, 0.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 80% 70%, rgba(0, 212, 255, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse 40% 30% at 50% 90%, rgba(180, 155, 255, 0.06) 0%, transparent 60%),
                var(--space-black);
            pointer-events: none;
        }

        /* ── Page Wrapper ───────────────────────────────────────── */
        .page-content { position: relative; z-index: 1; }

        /* ── Navbar ─────────────────────────────────────────────── */
        nav.site-nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            padding: 1rem 2rem;
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            background: rgba(3, 0, 20, 0.65);
            border-bottom: 1px solid var(--space-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.3s;
        }

        nav.site-nav .logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, var(--space-violet), var(--space-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            letter-spacing: -0.02em;
        }

        nav.site-nav .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            margin: 0; padding: 0;
        }

        nav.site-nav .nav-links a {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--space-muted);
            text-decoration: none;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            transition: color 0.2s;
            position: relative;
        }

        nav.site-nav .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, var(--space-purple), var(--space-cyan));
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        nav.site-nav .nav-links a:hover,
        nav.site-nav .nav-links a.active {
            color: var(--space-white);
        }

        nav.site-nav .nav-links a:hover::after,
        nav.site-nav .nav-links a.active::after {
            transform: scaleX(1);
        }

        /* ── Glass Cards ─────────────────────────────────────────── */
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--space-border);
            border-radius: 16px;
            backdrop-filter: blur(10px);
            transition: border-color 0.3s, transform 0.3s, box-shadow 0.3s;
        }

        .glass-card:hover {
            border-color: rgba(112, 66, 248, 0.45);
            transform: translateY(-4px);
            box-shadow: var(--glow-purple);
        }

        /* ── Buttons ─────────────────────────────────────────────── */
        .btn-primary {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.75rem;
            background: linear-gradient(135deg, var(--space-purple), #9d6ef5);
            color: #fff;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 50px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 20px rgba(112, 66, 248, 0.4);
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(112, 66, 248, 0.55);
        }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.75rem;
            background: transparent;
            color: var(--space-violet);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 50px;
            text-decoration: none;
            border: 1px solid rgba(112, 66, 248, 0.4);
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s, color 0.2s;
        }

        .btn-outline:hover {
            border-color: var(--space-purple);
            background: rgba(112, 66, 248, 0.1);
            color: var(--space-white);
        }

        /* ── Section Headings ────────────────────────────────────── */
        .section-tag {
            display: inline-block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--space-cyan);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 0.3rem 0.9rem;
            border: 1px solid rgba(0, 212, 255, 0.25);
            border-radius: 50px;
            margin-bottom: 1rem;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.1;
            letter-spacing: -0.03em;
            color: var(--space-white);
        }

        .section-title span {
            background: linear-gradient(135deg, var(--space-violet), var(--space-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Tech Badge ──────────────────────────────────────────── */
        .tech-badge {
            display: inline-block;
            padding: 0.2rem 0.65rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.7rem;
            font-weight: 500;
            color: var(--space-violet);
            background: rgba(112, 66, 248, 0.1);
            border: 1px solid rgba(112, 66, 248, 0.25);
            border-radius: 50px;
        }

        /* ── Glowing Divider ─────────────────────────────────────── */
        .glow-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--space-purple), var(--space-cyan), var(--space-purple), transparent);
            opacity: 0.4;
            margin: 5rem 0;
        }

        /* ── Mobile Menu ─────────────────────────────────────────── */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
            color: var(--space-white);
        }

        @media (max-width: 768px) {
            nav.site-nav .nav-links { display: none; }
            .mobile-menu-btn { display: block; }
            nav.site-nav .nav-links.open {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%; left: 0; right: 0;
                background: rgba(3, 0, 20, 0.97);
                padding: 1.5rem 2rem;
                gap: 1.25rem;
                border-bottom: 1px solid var(--space-border);
            }
        }

        /* ── Footer ──────────────────────────────────────────────── */
        footer.site-footer {
            position: relative; z-index: 1;
            border-top: 1px solid var(--space-border);
            padding: 3rem 2rem;
            text-align: center;
            font-size: 0.875rem;
            color: var(--space-muted);
        }

        /* ── Alert / Flash ───────────────────────────────────────── */
        .flash-success {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            background: rgba(0, 212, 100, 0.1);
            border: 1px solid rgba(0, 212, 100, 0.3);
            color: #4ade80;
            margin-bottom: 1.5rem;
        }

        .flash-error {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            background: rgba(248, 66, 66, 0.1);
            border: 1px solid rgba(248, 66, 66, 0.3);
            color: #f87171;
            margin-bottom: 1.5rem;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Star field background --}}
<div class="nebula-bg"></div>
<canvas id="star-canvas"></canvas>

{{-- Navigation --}}
<nav class="site-nav">
    <a href="{{ route('home') }}" class="logo">EB.dev</a>

    <ul class="nav-links" id="navLinks">
        <li><a href="{{ route('home') }}"         class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('about') }}"        class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('skills') }}"       class="{{ request()->routeIs('skills') ? 'active' : '' }}">Skills</a></li>
        <li><a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.*') ? 'active' : '' }}">Portfolio</a></li>
        <li><a href="{{ route('publications') }}" class="{{ request()->routeIs('publications') ? 'active' : '' }}">Publications</a></li>
        <li><a href="{{ route('experience') }}"   class="{{ request()->routeIs('experience') ? 'active' : '' }}">Experience</a></li>
        <li><a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Contact</a></li>
    </ul>

    <button class="mobile-menu-btn" id="menuToggle" aria-label="Toggle menu">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>
</nav>

{{-- Main content --}}
<main class="page-content" style="padding-top: 80px;">
    @if(session('success'))
        <div class="flash-success" style="max-width: 900px; margin: 1rem auto; padding: 1rem 2rem;">
            ✓ {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

{{-- Footer --}}
<footer class="site-footer">
    <div style="max-width: 900px; margin: 0 auto;">
        <p style="margin-bottom: 0.5rem;">
            Built with
            <span style="color: var(--space-violet);">Laravel</span> ·
            <span style="color: var(--space-cyan);">Tailwind CSS</span> ·
            <span style="color: var(--space-violet);">Three.js</span>
        </p>
        <p>© {{ date('Y') }} Emran Bhuiyan. All rights reserved.</p>
    </div>
</footer>

{{-- Star Canvas Script --}}
<script>
(function () {
    const canvas = document.getElementById('star-canvas');
    const ctx    = canvas.getContext('2d');
    let W, H, stars = [];

    function resize() {
        W = canvas.width  = window.innerWidth;
        H = canvas.height = window.innerHeight;
    }

    function initStars(n = 220) {
        stars = Array.from({ length: n }, () => ({
            x: Math.random() * W,
            y: Math.random() * H,
            r: Math.random() * 1.4 + 0.2,
            opacity: Math.random() * 0.7 + 0.2,
            speed: Math.random() * 0.15 + 0.02,
            twinkle: Math.random() * Math.PI * 2,
        }));
    }

    function draw() {
        ctx.clearRect(0, 0, W, H);
        stars.forEach(s => {
            s.twinkle += 0.012;
            const alpha = s.opacity * (0.7 + 0.3 * Math.sin(s.twinkle));
            ctx.beginPath();
            ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(200, 200, 255, ${alpha})`;
            ctx.fill();
            s.y += s.speed;
            if (s.y > H) { s.y = 0; s.x = Math.random() * W; }
        });
        requestAnimationFrame(draw);
    }

    resize();
    initStars();
    draw();
    window.addEventListener('resize', () => { resize(); initStars(); });

    // Mobile menu
    document.getElementById('menuToggle')?.addEventListener('click', () => {
        document.getElementById('navLinks')?.classList.toggle('open');
    });
}());
</script>

@stack('scripts')
</body>
</html>