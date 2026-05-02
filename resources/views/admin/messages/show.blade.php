@extends('layouts.admin')
@section('title', 'Message from ' . $message->name)

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">Message from {{ $message->name }}</div>
        <a href="{{ route('admin.messages.index') }}" style="font-size:.82rem;color:var(--admin-muted);text-decoration:none;">← Back to inbox</a>
    </div>
    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST"
          onsubmit="return confirm('Delete this message?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn-admin danger">Delete</button>
    </form>
</div>

<div style="max-width: 640px;">
    <div style="background:rgba(255,255,255,.025);border:1px solid var(--admin-border);border-radius:14px;padding:2rem;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;padding-bottom:1.5rem;border-bottom:1px solid var(--admin-border);">
            <div>
                <div class="admin-label">From</div>
                <div style="font-weight:600;">{{ $message->name }}</div>
            </div>
            <div>
                <div class="admin-label">Email</div>
                <a href="mailto:{{ $message->email }}" style="color:var(--admin-violet);text-decoration:none;">
                    {{ $message->email }}
                </a>
            </div>
            <div>
                <div class="admin-label">Received</div>
                <div style="font-size:.85rem;color:var(--admin-muted);">
                    {{ $message->created_at->format('M d, Y · H:i') }}
                    ({{ $message->created_at->diffForHumans() }})
                </div>
            </div>
            <div>
                <div class="admin-label">IP Address</div>
                <div style="font-family:'JetBrains Mono',monospace;font-size:.82rem;color:var(--admin-muted);">
                    {{ $message->ip_address ?? '—' }}
                </div>
            </div>
        </div>

        <div class="admin-label">Message</div>
        <div style="font-size:.95rem;line-height:1.75;color:rgba(232,232,240,.85);white-space:pre-wrap;">{{ $message->message }}</div>

        <div style="margin-top:2rem;">
            <a href="mailto:{{ $message->email }}?subject=Re: Your message&body=Hi {{ $message->name }},"
               class="btn-admin primary">
                Reply via Email →
            </a>
        </div>
    </div>
</div>

@endsection