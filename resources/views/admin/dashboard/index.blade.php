@extends('layouts.admin')
@section('title', 'Dashboard')

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">Dashboard</div>
        <div class="admin-page-subtitle">Welcome back, {{ auth()->user()->name ?? 'Admin' }}</div>
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-label">Total Projects</div>
        <div class="stat-card-value">{{ $stats['total_projects'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Published</div>
        <div class="stat-card-value" style="color:#4ade80;">{{ $stats['published'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Drafts</div>
        <div class="stat-card-value" style="color:var(--admin-muted);">{{ $stats['drafts'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Unread Messages</div>
        <div class="stat-card-value" style="color:#f87171;">{{ $stats['unread_messages'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Skills</div>
        <div class="stat-card-value">{{ $stats['total_skills'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Publications</div>
        <div class="stat-card-value">{{ $stats['total_publications'] }}</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">

    {{-- Recent Projects --}}
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h3 style="font-size:.9rem;font-weight:600;color:var(--admin-white);">Recent Projects</h3>
            <a href="{{ route('admin.portfolio.index') }}" style="font-size:.78rem;color:var(--admin-violet);text-decoration:none;">View all →</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProjects as $proj)
                    <tr>
                        <td>
                            <a href="{{ route('admin.portfolio.edit', $proj) }}"
                               style="color:var(--admin-white);text-decoration:none;font-weight:500;font-size:.85rem;">
                                {{ Str::limit($proj->title, 40) }}
                            </a>
                        </td>
                        <td>
                            <span class="{{ $proj->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                                {{ $proj->status }}
                            </span>
                        </td>
                        <td style="color:var(--admin-muted);font-size:.82rem;">{{ $proj->category->name ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;color:var(--admin-muted);">No projects yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Messages --}}
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h3 style="font-size:.9rem;font-weight:600;color:var(--admin-white);">Recent Messages</h3>
            <a href="{{ route('admin.messages.index') }}" style="font-size:.78rem;color:var(--admin-violet);text-decoration:none;">View all →</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>From</th>
                        <th>Preview</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentMessages as $msg)
                    <tr>
                        <td>
                            <a href="{{ route('admin.messages.show', $msg) }}"
                               style="color:var(--admin-white);text-decoration:none;font-weight:500;font-size:.85rem;">
                                {{ $msg->name }}
                            </a>
                        </td>
                        <td style="color:var(--admin-muted);font-size:.82rem;">{{ Str::limit($msg->message, 36) }}</td>
                        <td>
                            @if(!$msg->is_read)
                                <span style="font-family:'JetBrains Mono',monospace;font-size:.65rem;padding:.2rem .6rem;border-radius:50px;background:rgba(248,113,113,.1);color:#f87171;border:1px solid rgba(248,113,113,.25);">new</span>
                            @else
                                <span style="font-family:'JetBrains Mono',monospace;font-size:.65rem;color:var(--admin-muted);">read</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;color:var(--admin-muted);">No messages yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection