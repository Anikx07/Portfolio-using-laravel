@extends('layouts.app')
@section('title', 'Contact – Emran Bhuiyan')

@push('styles')
<style>
.contact-wrap {
    max-width: 900px;
    margin: 0 auto;
    padding: 4rem 2rem 6rem;
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 4rem;
    align-items: start;
}

.contact-info .section-tag { margin-bottom: 1rem; }

.contact-desc {
    font-size: 1rem;
    line-height: 1.75;
    color: rgba(232,232,240,0.7);
    margin: 1.5rem 0 2.5rem;
}

.contact-detail {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    text-decoration: none;
    color: var(--space-white);
    transition: color 0.2s;
}

.contact-detail:hover { color: var(--space-violet); }

.contact-icon {
    width: 44px; height: 44px;
    border-radius: 10px;
    background: rgba(112, 66, 248, 0.1);
    border: 1px solid var(--space-border);
    display: flex; align-items: center; justify-content: center;
    color: var(--space-violet);
    flex-shrink: 0;
}

.contact-detail-text small {
    display: block;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: var(--space-muted);
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 0.2rem;
}

.social-links {
    display: flex;
    gap: 0.75rem;
    margin-top: 2.5rem;
}

.social-link {
    width: 42px; height: 42px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.03);
    border: 1px solid var(--space-border);
    color: var(--space-muted);
    text-decoration: none;
    font-size: 1rem;
    transition: border-color 0.2s, color 0.2s, background 0.2s;
}

.social-link:hover {
    border-color: var(--space-purple);
    color: var(--space-white);
    background: rgba(112, 66, 248, 0.15);
}

/* ── Form ── */
.contact-form-wrap {
    background: rgba(255,255,255,0.025);
    border: 1px solid var(--space-border);
    border-radius: 18px;
    padding: 2.5rem;
    backdrop-filter: blur(10px);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.72rem;
    color: var(--space-muted);
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-bottom: 0.6rem;
}

.form-input,
.form-textarea {
    width: 100%;
    padding: 0.85rem 1.1rem;
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--space-border);
    border-radius: 10px;
    color: var(--space-white);
    font-family: 'Space Grotesk', sans-serif;
    font-size: 0.95rem;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-input:focus,
.form-textarea:focus {
    border-color: rgba(112, 66, 248, 0.6);
    box-shadow: 0 0 0 3px rgba(112, 66, 248, 0.12);
}

.form-input::placeholder,
.form-textarea::placeholder { color: var(--space-muted); }

.form-textarea {
    min-height: 140px;
    resize: vertical;
}

.form-error {
    font-size: 0.78rem;
    color: #f87171;
    margin-top: 0.4rem;
    font-family: 'JetBrains Mono', monospace;
}

.form-submit {
    width: 100%;
    padding: 0.9rem;
    background: linear-gradient(135deg, var(--space-purple), #9d6ef5);
    color: #fff;
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 4px 20px rgba(112, 66, 248, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.form-submit:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(112, 66, 248, 0.55);
}

@media (max-width: 768px) {
    .contact-wrap { grid-template-columns: 1fr; gap: 2.5rem; }
}
</style>
@endpush

@section('content')

<div style="text-align:center; padding: 4rem 2rem 1rem;">
    <div class="section-tag">// contact</div>
    <h1 class="section-title">Let's <span>Connect</span></h1>
    <p style="color:var(--space-muted); margin-top:1rem; max-width:520px; margin-inline:auto; line-height:1.7;">
        Open to freelance projects, remote opportunities, and interesting collaborations.
    </p>
</div>

<div class="contact-wrap">

    {{-- ── Left: Info ── --}}
    <div class="contact-info">
        <p class="contact-desc">
            Whether you have a project in mind, a question about my work, or just want to say hi —
            my inbox is always open.
        </p>

        <a href="mailto:emran@example.com" class="contact-detail">
            <div class="contact-icon">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
            </div>
            <div class="contact-detail-text">
                <small>Email</small>
                emran@example.com
            </div>
        </a>

        <div class="contact-detail">
            <div class="contact-icon">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <div class="contact-detail-text">
                <small>Location</small>
                Bhairab, Kishoreganj, Bangladesh
            </div>
        </div>

        <div class="contact-detail">
            <div class="contact-icon">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12,6 12,12 16,14"/>
                </svg>
            </div>
            <div class="contact-detail-text">
                <small>Response Time</small>
                Usually within 24 hours
            </div>
        </div>

        <div class="social-links">
            <a href="https://github.com/" target="_blank" rel="noopener" class="social-link" title="GitHub">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
            </a>
            <a href="https://linkedin.com/" target="_blank" rel="noopener" class="social-link" title="LinkedIn">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>
            <a href="https://fiverr.com/" target="_blank" rel="noopener" class="social-link" title="Fiverr">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M16.25 16.25v-10h-10v10h10zm-8.375-6.25a1.875 1.875 0 113.75 0 1.875 1.875 0 01-3.75 0z"/><path d="M2 2h20v20H2z" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
            </a>
        </div>
    </div>

    {{-- ── Right: Form ── --}}
    <div class="contact-form-wrap">
        <form action="{{ route('contact.store') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Your Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-input @error('name') border-red-500 @enderror"
                    placeholder="John Doe"
                    value="{{ old('name') }}"
                    required
                >
                @error('name')
                    <div class="form-error">⚠ {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input @error('email') border-red-500 @enderror"
                    placeholder="john@example.com"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <div class="form-error">⚠ {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="message" class="form-label">Message</label>
                <textarea
                    id="message"
                    name="message"
                    class="form-textarea @error('message') border-red-500 @enderror"
                    placeholder="Tell me about your project or what you need help with..."
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <div class="form-error">⚠ {{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="form-submit">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="22" y1="2" x2="11" y2="13"/>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
                Send Message
            </button>
        </form>
    </div>

</div>
@endsection