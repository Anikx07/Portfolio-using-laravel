@extends('layouts.admin')
@section('title', 'Edit Project')

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">Edit: {{ Str::limit($portfolio->title, 50) }}</div>
        <a href="{{ route('admin.portfolio.index') }}" style="font-size:.82rem;color:var(--admin-muted);text-decoration:none;">← Back to list</a>
    </div>
    <div style="display:flex;gap:.75rem;">
        <a href="{{ route('portfolio.show', $portfolio->slug) }}" target="_blank" class="btn-admin secondary">
            View Live ↗
        </a>
        <form action="{{ route('admin.portfolio.toggle-status', $portfolio) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="btn-admin {{ $portfolio->status === 'published' ? 'danger' : 'primary' }}">
                {{ $portfolio->status === 'published' ? 'Unpublish' : 'Publish' }}
            </button>
        </form>
    </div>
</div>

<div style="max-width: 780px;">
    <form action="{{ route('admin.portfolio.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
            <div class="admin-form-group" style="grid-column:1/-1;">
                <label class="admin-label">Project Title *</label>
                <input type="text" name="title" class="admin-input"
                       value="{{ old('title', $portfolio->title) }}" required>
                @error('title')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Category *</label>
                <select name="category_id" class="admin-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $portfolio->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Project Type *</label>
                <select name="project_type" class="admin-select" required>
                    @foreach(['Application','Web Development','Publication','Others'] as $type)
                        <option value="{{ $type }}"
                            {{ old('project_type', $portfolio->project_type) === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="admin-form-group" style="grid-column:1/-1;">
                <label class="admin-label">Short Description *</label>
                <textarea name="description" class="admin-textarea" rows="3" required>{{ old('description', $portfolio->description) }}</textarea>
            </div>

            <div class="admin-form-group" style="grid-column:1/-1;">
                <label class="admin-label">Full Description</label>
                <textarea name="full_description" class="admin-textarea" rows="6">{{ old('full_description', $portfolio->full_description) }}</textarea>
            </div>

            <div class="admin-form-group" style="grid-column:1/-1;">
                <label class="admin-label">Technologies Used</label>
                <input type="text" name="technologies_used" class="admin-input"
                       value="{{ old('technologies_used', implode(', ', $portfolio->technologies_used ?? [])) }}"
                       placeholder="Laravel, MySQL, Tailwind CSS">
                <div class="form-hint">Comma-separated</div>
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Live URL</label>
                <input type="url" name="project_url" class="admin-input"
                       value="{{ old('project_url', $portfolio->project_url) }}">
            </div>

            <div class="admin-form-group">
                <label class="admin-label">GitHub URL</label>
                <input type="url" name="github_url" class="admin-input"
                       value="{{ old('github_url', $portfolio->github_url) }}">
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Thumbnail Image</label>
                @if($portfolio->thumbnail_image)
                    <div style="margin-bottom:.75rem;">
                        <img src="{{ $portfolio->thumbnail_url }}" alt="Current thumbnail"
                             style="height:80px;border-radius:8px;border:1px solid var(--admin-border);">
                    </div>
                @endif
                <input type="file" name="thumbnail_image" class="admin-input" accept="image/*">
                <div class="form-hint">Leave blank to keep current</div>
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Sort Order</label>
                <input type="number" name="sort_order" class="admin-input"
                       value="{{ old('sort_order', $portfolio->sort_order) }}" min="0">
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Status *</label>
                <select name="status" class="admin-select" required>
                    <option value="draft" {{ old('status', $portfolio->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $portfolio->status) === 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>

            <div class="admin-form-group" style="display:flex;align-items:center;gap:.75rem;padding-top:1.5rem;">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" id="is_featured" value="1"
                       {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}
                       style="width:16px;height:16px;accent-color:var(--admin-purple);">
                <label for="is_featured" class="admin-label" style="margin:0;cursor:pointer;">Feature on homepage</label>
            </div>
        </div>

        <div style="display:flex;gap:1rem;margin-top:1rem;">
            <button type="submit" class="btn-admin primary" style="padding:.65rem 1.5rem;font-size:.9rem;">
                Save Changes
            </button>
            <a href="{{ route('admin.portfolio.index') }}" class="btn-admin secondary"
               style="padding:.65rem 1.5rem;font-size:.9rem;">Cancel</a>
        </div>
    </form>
</div>

@endsection