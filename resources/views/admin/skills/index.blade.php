@extends('layouts.admin')
@section('title', 'Skills')

@section('admin-content')

<div class="admin-page-header">
    <div><div class="admin-page-title">Skills</div></div>
    <a href="{{ route('admin.skills.create') }}" class="btn-admin primary">+ Add Skill</a>
</div>

@foreach($skills as $category => $items)
<div style="margin-bottom: 2rem;">
    <div style="font-family:'JetBrains Mono',monospace;font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--admin-muted);margin-bottom:.75rem;">
        {{ $category }} ({{ $items->count() }})
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>Name</th><th>Proficiency</th><th>Visible</th><th>Order</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($items as $skill)
                <tr>
                    <td style="font-weight:500;">{{ $skill->name }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div style="flex:1;max-width:120px;height:4px;background:rgba(255,255,255,.08);border-radius:2px;overflow:hidden;">
                                <div style="height:100%;width:{{ $skill->proficiency }}%;background:linear-gradient(90deg,var(--admin-purple),var(--admin-cyan));border-radius:2px;"></div>
                            </div>
                            <span style="font-family:'JetBrains Mono',monospace;font-size:.72rem;color:var(--admin-muted);">{{ $skill->proficiency }}%</span>
                        </div>
                    </td>
                    <td>
                        @if($skill->is_visible)
                            <span style="color:#4ade80;font-size:.82rem;">●</span>
                        @else
                            <span style="color:var(--admin-muted);font-size:.82rem;">○</span>
                        @endif
                    </td>
                    <td style="font-family:'JetBrains Mono',monospace;font-size:.78rem;color:var(--admin-muted);">{{ $skill->sort_order }}</td>
                    <td>
                        <div style="display:flex;gap:.5rem;">
                            <a href="{{ route('admin.skills.edit', $skill) }}" class="btn-admin secondary" style="padding:.35rem .75rem;font-size:.75rem;">Edit</a>
                            <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST"
                                  onsubmit="return confirm('Delete this skill?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-admin danger" style="padding:.35rem .75rem;font-size:.75rem;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endforeach

@endsection