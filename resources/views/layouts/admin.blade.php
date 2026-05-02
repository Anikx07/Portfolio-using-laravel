<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin – @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --admin-bg:     #0d0d14;
            --admin-sidebar:#111120;
            --admin-border: rgba(112, 66, 248, 0.15);
            --admin-purple: #7042f8;
            --admin-violet: #b49bff;
            --admin-cyan:   #00d4ff;
            --admin-white:  #e8e8f0;
            --admin-muted:  #6b6b8e;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            background: var(--admin-bg);
            color: var(--admin-white);
            font-family: 'Space Grotesk', sans-serif;
            margin: 0; padding: 0;
            height: 100%;
        }

        .admin-shell {
            display: grid;
            grid-template-columns: 240px 1fr;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            background: var(--admin-sidebar);
            border-right: 1px solid var(--admin-border);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-logo {
            padding: 1.75rem 1.5rem;
            font-size: 1.1rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--admin-violet), var(--admin-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            border-bottom: 1px solid var(--admin-border);
            letter-spacing: -0.02em;
        }

        .sidebar-nav { padding: 1rem 0.75rem; flex: 1; }

        .nav-section-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.62rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--admin-muted);
            padding: 0.75rem 0.75rem 0.4rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--admin-muted);
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,0.05);
            color: var(--admin-white);
        }

        .sidebar-link.active {
            background: rgba(112, 66, 248, 0.15);
            color: var(--admin-violet);
        }

        .sidebar-link svg { opacity: 0.7; flex-shrink: 0; }
        .sidebar-link.active svg { opacity: 1; }

        .sidebar-badge {
            margin-left: auto;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem;
            padding: 0.15rem 0.5rem;
            border-radius: 50px;
            background: rgba(248, 66, 66, 0.2);
            color: #f87171;
            border: 1px solid rgba(248, 66, 66, 0.3);
        }

        .sidebar-footer {
            padding: 1.25rem;
            border-top: 1px solid var(--admin-border);
            font-size: 0.8rem;
            color: var(--admin-muted);
        }

        /* Main area */
        .admin-main { display: flex; flex-direction: column; }

        .admin-topbar {
            padding: 1rem 2rem;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(13, 13, 20, 0.8);
            backdrop-filter: blur(8px);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .topbar-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--admin-white);
        }

        .topbar-right { display: flex; align-items: center; gap: 1rem; }

        .admin-content { padding: 2rem; flex: 1; }

        /* Flash messages */
        .admin-flash {
            padding: 0.85rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .admin-flash.success {
            background: rgba(74, 222, 128, 0.08);
            border: 1px solid rgba(74, 222, 128, 0.25);
            color: #4ade80;
        }

        .admin-flash.error {
            background: rgba(248, 113, 113, 0.08);
            border: 1px solid rgba(248, 113, 113, 0.25);
            color: #f87171;
        }

        /* Admin table */
        .admin-table-wrap {
            background: rgba(255,255,255,0.02);
            border: 1px solid var(--admin-border);
            border-radius: 12px;
            overflow: hidden;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        .admin-table th {
            padding: 0.85rem 1.25rem;
            text-align: left;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--admin-muted);
            border-bottom: 1px solid var(--admin-border);
            background: rgba(255,255,255,0.02);
        }

        .admin-table td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            color: var(--admin-white);
        }

        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tr:hover td { background: rgba(255,255,255,0.02); }

        /* Status badges */
        .badge-published {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem;
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            background: rgba(74, 222, 128, 0.1);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.25);
        }

        .badge-draft {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem;
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            background: rgba(255,255,255,0.06);
            color: var(--admin-muted);
            border: 1px solid var(--admin-border);
        }

        /* Buttons */
        .btn-admin {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: opacity 0.15s;
        }

        .btn-admin:hover { opacity: 0.85; }

        .btn-admin.primary {
            background: linear-gradient(135deg, var(--admin-purple), #9d6ef5);
            color: #fff;
        }

        .btn-admin.danger {
            background: rgba(248, 113, 113, 0.15);
            color: #f87171;
            border: 1px solid rgba(248, 113, 113, 0.3);
        }

        .btn-admin.secondary {
            background: rgba(255,255,255,0.06);
            color: var(--admin-white);
            border: 1px solid var(--admin-border);
        }

        /* Form */
        .admin-form-group { margin-bottom: 1.5rem; }

        .admin-label {
            display: block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--admin-muted);
            margin-bottom: 0.5rem;
        }

        .admin-input,
        .admin-textarea,
        .admin-select {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--admin-border);
            border-radius: 8px;
            color: var(--admin-white);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .admin-input:focus,
        .admin-textarea:focus,
        .admin-select:focus {
            border-color: rgba(112, 66, 248, 0.6);
        }

        .admin-textarea { min-height: 120px; resize: vertical; }

        .admin-select option { background: var(--admin-sidebar); }

        .admin-input::placeholder,
        .admin-textarea::placeholder { color: var(--admin-muted); }

        .form-hint {
            font-size: 0.75rem;
            color: var(--admin-muted);
            margin-top: 0.35rem;
        }

        .form-error-inline {
            font-size: 0.75rem;
            color: #f87171;
            margin-top: 0.35rem;
        }

        /* Page header */
        .admin-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .admin-page-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--admin-white);
        }

        .admin-page-subtitle {
            font-size: 0.85rem;
            color: var(--admin-muted);
            margin-top: 0.2rem;
        }

        /* Stats cards */
        .stat-card {
            background: rgba(255,255,255,0.025);
            border: 1px solid var(--admin-border);
            border-radius: 12px;
            padding: 1.5rem;
        }

        .stat-card-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--admin-muted);
            margin-bottom: 0.75rem;
        }

        .stat-card-value {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--admin-white);
            line-height: 1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 1rem;
            margin-bottom: 2.5rem;
        }
    </style>
    @stack('admin-styles')
</head>
<body>

<div class="admin-shell">

    {{-- ── Sidebar ── --}}
    <aside class="admin-sidebar">
        <div class="sidebar-logo">⚡ Portfolio Admin</div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15,3 21,3 21,9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                View Site
            </a>

            <div class="nav-section-label" style="margin-top:.75rem;">Content</div>
            <a href="{{ route('admin.portfolio.index') }}" class="sidebar-link {{ request()->routeIs('admin.portfolio.*') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                Portfolio
            </a>
            <a href="{{ route('admin.skills.index') }}" class="sidebar-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Skills
            </a>
            <a href="{{ route('admin.publications.index') }}" class="sidebar-link {{ request()->routeIs('admin.publications.*') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Publications
            </a>
            <a href="{{ route('admin.experiences.index') }}" class="sidebar-link {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Experience
            </a>

            <div class="nav-section-label" style="margin-top:.75rem;">Inbox</div>
            <a href="{{ route('admin.messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                Messages
                @php $unread = \App\Models\Message::unread()->count(); @endphp
                @if($unread > 0)
                    <span class="sidebar-badge">{{ $unread }}</span>
                @endif
            </a>
        </nav>

        <div class="sidebar-footer">
            <div>Logged in as</div>
            <div style="color:var(--admin-white);font-weight:600;margin-top:.25rem;">
                {{ auth()->user()->name ?? 'Admin' }}
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin-top:.75rem;">
                @csrf
                <button type="submit" style="background:none;border:none;color:var(--admin-muted);cursor:pointer;font-size:.8rem;padding:0;">
                    Sign out →
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main ── --}}
    <div class="admin-main">
        <div class="admin-topbar">
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="topbar-right">
                <a href="{{ route('admin.portfolio.create') }}" class="btn-admin primary" style="font-size:.78rem;padding:.4rem .9rem;">
                    + New Project
                </a>
            </div>
        </div>

        <div class="admin-content">
            @if(session('success'))
                <div class="admin-flash success">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="admin-flash error">✗ {{ session('error') }}</div>
            @endif

            @yield('admin-content')
        </div>
    </div>

</div>

@stack('admin-scripts')
</body>
</html>