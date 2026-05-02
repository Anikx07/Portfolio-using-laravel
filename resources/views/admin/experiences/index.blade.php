@extends('layouts.admin')
@section('title', 'Experience')

@section('admin-content')

<div class="admin-page-header">
    <div><div class="admin-page-title">Experience &amp; Activities</div></div>
    <a href="{{ route('admin.experiences.create') }}" class="btn-admin primary">+ Add Experience</a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr><th>Title</th><th>Organization</th><th>Type</th><th>Period</th><th>Current</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($experiences as $exp)
            <tr>
                <td style="font-weight:500;font-size:.88rem;">{{ $exp->title }}</td>
                <td style="font-size:.82rem;color:var(--admin-muted);">{{ $exp->organization ?? '—' }}</td>
                <td style="font-size:.82rem;color:var(--admin-violet);">{{ $exp->type }}</td>
                <td style="font-family:'JetBrains Mono',monospace;font-size:.72rem;color:var(--admin-muted);">
                    {{ $exp->date_range ?: '—' }}
                </td>
                <td>
                    @if($exp->is_current)
                        <span style="color:#4ade80;font-size:.82rem;">● Now</span>
                    @else
                        <span style="color:var(--admin-muted);font-size:.82rem;">—</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:.5rem;">
                        <a href="{{ route('admin.experiences.edit', $exp) }}" class="btn-admin secondary"
                           style="padding:.35rem .75rem;font-size:.75rem;">Edit</a>
                        <form action="{{ route('admin.experiences.destroy', $exp) }}" method="POST"
                              onsubmit="return confirm('Delete?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-admin danger" style="padding:.35rem .75rem;font-size:.75rem;">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:var(--admin-muted);">No experiences yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection