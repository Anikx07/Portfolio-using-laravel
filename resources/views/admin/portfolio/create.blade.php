@extends('layouts.admin')
@section('title', 'Add New Project')

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">Add New Project</div>
        <a href="{{ route('admin.portfolio.index') }}" style="font-size:.82rem;color:var(--admin-muted);text-decoration:none;">← Back to list</a>
    </div>
</div>

<div style="max-width: 780px;">
    <form action="{{ route('admin.portfolio.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
            <div class="admin-form-group" style="grid-column:1/-1;">
                <label class="admin-label">Project Title *</label>
                <input type="text" name="title" class="admin-input" value="{{ old('title') }}"
                       placeholder="e.g. Alvi Bike Point Platform" required>
                @error('title')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Category *</label>
                <select name="category_id" class="admin-select" required>
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Project Type *</label>
                <select name="project_type" class="admin-select" required>
                    @foreach(['Application','Web Development','Publication','Others'] as $type)
                        <option value="{{ $type }}" {{ old('project_type') === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                @error('project_type')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group" style="grid-column:1/-1;">
                <label class="admin-label">Short Description *</label>
                <textarea name="description" class="admin-textarea" rows="3"
                          placeholder="Brief summary shown on cards" required>{{ old('description') }}</textarea>
                @error('description')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group" style="grid-column:1/-1;">
                <label class="admin-label">Full Description</label>
                <textarea name="full_description" class="admin-textarea" rows="6"
                          placeholder="Detailed description for the project detail page">{{ old('full_description') }}</textarea>
                @error('full_description')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group" style="grid-column:1/-1;">
                <label class="admin-label">Technologies Used</label>
                <input type="text" name="technologies_used" class="admin-input"
                       value="{{ old('technologies_used') }}"
                       placeholder="Laravel, MySQL, Tailwind CSS, Vite">
                <div class="form-hint">Comma-separated list</div>
                @error('technologies_used')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Live URL</label>
                <input type="url" name="project_url" class="admin-input"
                       value="{{ old('project_url') }}" placeholder="https://yourproject.com">
                @error('project_url')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label">GitHub URL</label>
                <input type="url" name="github_url" class="admin-input"
                       value="{{ old('github_url') }}" placeholder="https://github.com/...">
                @error('github_url')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Thumbnail Image</label>
                <input type="file" name="thumbnail_image" class="admin-input" accept="image/*">
                <div class="form-hint">Max 2MB. jpg, png, webp</div>
                @error('thumbnail_image')<div class="form-error-inline">{{ $message }}</div>@enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Sort Order</label>
                <input type="number" name="sort_order" class="admin-input"
                       value="{{ old('sort_order', 0) }}" min="0">
                <div class="form-hint">Lower = shown first</div>
            </div>

            <div class="admin-form-group">
                <label class="admin-label">Status *</label>
                <select name="status" class="admin-select" required>
                    <option value="draft" {{ old('status','draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>

            <div class="admin-form-group" style="display:flex;align-items:center;gap:.75rem;padding-top:1.5rem;">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" id="is_featured" value="1"
                       {{ old('is_featured') ? 'checked' : '' }}
                       style="width:16px;height:16px;accent-color:var(--admin-purple);">
                <label for="is_featured" class="admin-label" style="margin:0;cursor:pointer;">
                    Feature on homepage
                </label>
            </div>
        </div>

        <div style="display:flex;gap:1rem;margin-top:1rem;">
            <button type="submit" class="btn-admin primary" style="padding:.65rem 1.5rem;font-size:.9rem;">
                Create Project
            </button>
            <a href="{{ route('admin.portfolio.index') }}" class="btn-admin secondary"
               style="padding:.65rem 1.5rem;font-size:.9rem;">Cancel</a>
        </div>
    </form>
</div>

@endsection