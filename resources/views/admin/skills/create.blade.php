@extends('layouts.admin')
@section('title', isset($skill) ? 'Edit Skill' : 'Add Skill')

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">{{ isset($skill) ? 'Edit Skill' : 'Add New Skill' }}</div>
        <a href="{{ route('admin.skills.index') }}" style="font-size:.82rem;color:var(--admin-muted);text-decoration:none;">← Back</a>
    </div>
</div>

<div style="max-width: 520px;">
    <form action="{{ isset($skill) ? route('admin.skills.update', $skill) : route('admin.skills.store') }}"
          method="POST">
        @csrf
        @if(isset($skill)) @method('PUT') @endif

        <div class="admin-form-group">
            <label class="admin-label">Skill Name *</label>
            <input type="text" name="name" class="admin-input"
                   value="{{ old('name', $skill->name ?? '') }}"
                   placeholder="e.g. Laravel" required>
            @error('name')<div class="form-error-inline">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Category *</label>
            <select name="category" class="admin-select" required>
                @foreach(['Frontend','Backend','Database','Cloud & Data Engineering','Tools & Platforms','Networking & Systems'] as $cat)
                    <option value="{{ $cat }}"
                        {{ old('category', $skill->category ?? '') === $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
            @error('category')<div class="form-error-inline">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Proficiency (0–100) *</label>
            <input type="range" name="proficiency" id="proficiencyRange"
                   min="0" max="100" step="5"
                   value="{{ old('proficiency', $skill->proficiency ?? 80) }}"
                   style="width:100%;accent-color:var(--admin-purple);"
                   oninput="document.getElementById('profValue').textContent = this.value + '%'">
            <div style="font-family:'JetBrains Mono',monospace;font-size:.82rem;color:var(--admin-violet);margin-top:.4rem;" id="profValue">
                {{ old('proficiency', $skill->proficiency ?? 80) }}%
            </div>
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Icon Class (optional)</label>
            <input type="text" name="icon" class="admin-input"
                   value="{{ old('icon', $skill->icon ?? '') }}"
                   placeholder="devicon-laravel-plain or 🚀">
            <div class="form-hint">Devicon class or emoji</div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="admin-form-group">
                <label class="admin-label">Sort Order</label>
                <input type="number" name="sort_order" class="admin-input"
                       value="{{ old('sort_order', $skill->sort_order ?? 0) }}" min="0">
            </div>
            <div class="admin-form-group" style="display:flex;align-items:center;gap:.75rem;padding-top:1.75rem;">
                <input type="hidden" name="is_visible" value="0">
                <input type="checkbox" name="is_visible" id="is_visible" value="1"
                       {{ old('is_visible', $skill->is_visible ?? true) ? 'checked' : '' }}
                       style="width:16px;height:16px;accent-color:var(--admin-purple);">
                <label for="is_visible" class="admin-label" style="margin:0;cursor:pointer;">Visible</label>
            </div>
        </div>

        <div style="display:flex;gap:1rem;">
            <button type="submit" class="btn-admin primary" style="padding:.65rem 1.5rem;font-size:.9rem;">
                {{ isset($skill) ? 'Save Changes' : 'Add Skill' }}
            </button>
            <a href="{{ route('admin.skills.index') }}" class="btn-admin secondary"
               style="padding:.65rem 1.5rem;font-size:.9rem;">Cancel</a>
        </div>
    </form>
</div>

@endsection