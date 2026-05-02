@extends('layouts.admin')
@section('title', 'Portfolio Projects')

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">Portfolio Projects</div>
        <div class="admin-page-subtitle">{{ $portfolios->total() }} total projects</div>
    </div>
    <a href="{{ route('admin.portfolio.create') }}" class="btn-admin primary">
        + New Project
    </a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Type</th>
                <th>Status</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($portfolios as $project)
            <tr>
                <td>
                    <div style="font-weight:600;font-size:.88rem;">{{ $project->title }}</div>
                    <div style="font-family:'JetBrains Mono',monospace;font-size:.68rem;color:var(--admin-muted);">
                        /portfolio/{{ $project->slug }}
                    </div>
                </td>
                <td style="font-size:.85rem;color:var(--admin-violet);">
                    {{ $project->category->name ?? '—' }}
                </td>
                <td style="font-size:.82rem;color:var(--admin-muted);">{{ $project->project_type }}</td>
                <td>
                    <span class="{{ $project->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                        {{ $project->status }}
                    </span>
                </td>
                <td>
                    @if($project->is_featured)
                        <span style="color:#facc15;font-size:.85rem;">★</span>
                    @else
                        <span style="color:var(--admin-muted);font-size:.85rem;">☆</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;">
                        <a href="{{ route('portfolio.show', $project->slug) }}" target="_blank"
                           class="btn-admin secondary" style="padding:.35rem .75rem;font-size:.75rem;">View</a>
                        <a href="{{ route('admin.portfolio.edit', $project) }}"
                           class="btn-admin secondary" style="padding:.35rem .75rem;font-size:.75rem;">Edit</a>

                        <form action="{{ route('admin.portfolio.toggle-status', $project) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-admin secondary" style="padding:.35rem .75rem;font-size:.75rem;">
                                {{ $project->status === 'published' ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.portfolio.destroy', $project) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Delete this project?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-admin danger" style="padding:.35rem .75rem;font-size:.75rem;">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:3rem;color:var(--admin-muted);">
                    No projects yet.
                    <a href="{{ route('admin.portfolio.create') }}" style="color:var(--admin-violet);">Create one →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($portfolios->hasPages())
<div style="margin-top: 1.5rem;">
    {{ $portfolios->links() }}
</div>
@endif

@endsection