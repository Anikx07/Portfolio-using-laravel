@extends('layouts.admin')
@section('title', 'Messages')

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">Messages</div>
        <div class="admin-page-subtitle">{{ $messages->total() }} total messages</div>
    </div>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>From</th>
                <th>Email</th>
                <th>Preview</th>
                <th>Received</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
            <tr style="{{ !$msg->is_read ? 'background:rgba(112,66,248,0.04)' : '' }}">
                <td style="font-weight: {{ !$msg->is_read ? '600' : '400' }};">{{ $msg->name }}</td>
                <td style="font-size:.82rem;color:var(--admin-muted);">{{ $msg->email }}</td>
                <td style="font-size:.82rem;color:var(--admin-muted);">{{ Str::limit($msg->message, 50) }}</td>
                <td style="font-family:'JetBrains Mono',monospace;font-size:.72rem;color:var(--admin-muted);">
                    {{ $msg->created_at->diffForHumans() }}
                </td>
                <td>
                    @if(!$msg->is_read)
                        <span style="font-family:'JetBrains Mono',monospace;font-size:.65rem;padding:.2rem .6rem;border-radius:50px;background:rgba(248,113,113,.1);color:#f87171;border:1px solid rgba(248,113,113,.25);">new</span>
                    @else
                        <span style="font-family:'JetBrains Mono',monospace;font-size:.65rem;color:var(--admin-muted);">read</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:.5rem;">
                        <a href="{{ route('admin.messages.show', $msg) }}" class="btn-admin secondary"
                           style="padding:.35rem .75rem;font-size:.75rem;">Read</a>
                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST"
                              onsubmit="return confirm('Delete this message?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-admin danger" style="padding:.35rem .75rem;font-size:.75rem;">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:3rem;color:var(--admin-muted);">No messages yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($messages->hasPages())
<div style="margin-top: 1.5rem;">{{ $messages->links() }}</div>
@endif

@endsection