@extends('layouts.admin')
@section('title', isset($publication) ? 'Edit Publication' : 'Add Publication')

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">{{ isset($publication) ? 'Edit Publication' : 'Add Publication' }}</div>
        <a href="{{ route('admin.publications.index') }}" style="font-size:.82rem;color:var(--admin-muted);text-decoration:none;">← Back</a>
    </div>
</div>

<div style="max-width: 600px;">
    <form action="{{ isset($publication) ? route('admin.publications.update', $publication) : route('admin.publications.store') }}"
          method="POST">
        @csrf
        @if(isset($publication)) @method('PUT') @endif

        <div class="admin-form-group">
            <label class="admin-label">Title *</label>
            <input type="text" name="title" class="admin-input"
                   value="{{ old('title', $publication->title ?? '') }}" required>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="admin-form-group">
                <label class="admin-label">Type *</label>
                <select name="type" class="admin-select" required>
                    @foreach(['Thesis','Research Paper','Article','Certificate','Other'] as $t)
                        <option value="{{ $t }}"
                            {{ old('type', $publication->type ?? '') === $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">Year *</label>
                <input type="number" name="year" class="admin-input"
                       value="{{ old('year', $publication->year ?? date('Y')) }}"
                       min="2000" max="2099" required>
            </div>
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Institution</label>
            <input type="text" name="institution" class="admin-input"
                   value="{{ old('institution', $publication->institution ?? '') }}"
                   placeholder="e.g. IIT Jahangirnagar University">
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Description</label>
            <textarea name="description" class="admin-textarea" rows="4">{{ old('description', $publication->description ?? '') }}</textarea>
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Link / URL</label>
            <input type="url" name="link" class="admin-input"
                   value="{{ old('link', $publication->link ?? '') }}"
                   placeholder="https://...">
        </div>

        <div class="admin-form-group" style="display:flex;align-items:center;gap:.75rem;">
            <input type="hidden" name="is_visible" value="0">
            <input type="checkbox" name="is_visible" id="pub_visible" value="1"
                   {{ old('is_visible', $publication->is_visible ?? true) ? 'checked' : '' }}
                   style="width:16px;height:16px;accent-color:var(--admin-purple);">
            <label for="pub_visible" class="admin-label" style="margin:0;cursor:pointer;">Visible on site</label>
        </div>

        <div style="display:flex;gap:1rem;">
            <button type="submit" class="btn-admin primary" style="padding:.65rem 1.5rem;">
                {{ isset($publication) ? 'Save Changes' : 'Add Publication' }}
            </button>
            <a href="{{ route('admin.publications.index') }}" class="btn-admin secondary" style="padding:.65rem 1.5rem;">Cancel</a>
        </div>
    </form>
</div>

@endsection