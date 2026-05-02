@extends('layouts.admin')
@section('title', 'Publications')

@section('admin-content')

<div class="admin-page-header">
    <div><div class="admin-page-title">Publications</div></div>
    <a href="{{ route('admin.publications.create') }}" class="btn-admin primary">+ Add Publication</a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr><th>Title</th><th>Type</th><th>Institution</th><th>Year</th><th>Visible</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($publications as $pub)
            <tr>
                <td style="font-weight:500;font-size:.88rem;">{{ Str::limit($pub->title, 55) }}</td>
                <td style="font-size:.82rem;color:var(--admin-violet);">{{ $pub->type }}</td>
                <td style="font-size:.82rem;color:var(--admin-muted);">{{ $pub->institution ?? '—' }}</td>
                <td style="font-family:'JetBrains Mono',monospace;font-size:.78rem;color:var(--admin-cyan);">{{ $pub->year }}</td>
                <td>
                    @if($pub->is_visible)
                        <span style="color:#4ade80;font-size:.82rem;">●</span>
                    @else
                        <span style="color:var(--admin-muted);font-size:.82rem;">○</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:.5rem;">
                        <a href="{{ route('admin.publications.edit', $pub) }}" class="btn-admin secondary" style="padding:.35rem .75rem;font-size:.75rem;">Edit</a>
                        <form action="{{ route('admin.publications.destroy', $pub) }}" method="POST"
                              onsubmit="return confirm('Delete?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-admin danger" style="padding:.35rem .75rem;font-size:.75rem;">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:var(--admin-muted);">No publications yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection