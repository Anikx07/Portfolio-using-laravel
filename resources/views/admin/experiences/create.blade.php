@extends('layouts.admin')
@section('title', isset($experience) ? 'Edit Experience' : 'Add Experience')

@section('admin-content')

<div class="admin-page-header">
    <div>
        <div class="admin-page-title">{{ isset($experience) ? 'Edit Experience' : 'Add Experience' }}</div>
        <a href="{{ route('admin.experiences.index') }}" style="font-size:.82rem;color:var(--admin-muted);text-decoration:none;">← Back</a>
    </div>
</div>

<div style="max-width: 600px;">
    <form action="{{ isset($experience) ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}"
          method="POST">
        @csrf
        @if(isset($experience)) @method('PUT') @endif

        <div class="admin-form-group">
            <label class="admin-label">Title *</label>
            <input type="text" name="title" class="admin-input"
                   value="{{ old('title', $experience->title ?? '') }}" required>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="admin-form-group">
                <label class="admin-label">Organization</label>
                <input type="text" name="organization" class="admin-input"
                       value="{{ old('organization', $experience->organization ?? '') }}">
            </div>
            <div class="admin-form-group">
                <label class="admin-label">Type *</label>
                <select name="type" class="admin-select" required>
                    @foreach(['Academic','Freelance','Hardware / Arduino','Networking','Cloud Computing','Other'] as $t)
                        <option value="{{ $t }}"
                            {{ old('type', $experience->type ?? '') === $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">Start Date</label>
                <input type="date" name="start_date" class="admin-input"
                       value="{{ old('start_date', isset($experience->start_date) ? $experience->start_date->format('Y-m-d') : '') }}">
            </div>
            <div class="admin-form-group">
                <label class="admin-label">End Date</label>
                <input type="date" name="end_date" class="admin-input"
                       value="{{ old('end_date', isset($experience->end_date) ? $experience->end_date->format('Y-m-d') : '') }}">
                <div class="form-hint">Leave blank if currently active</div>
            </div>
        </div>

        <div class="admin-form-group" style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;">
            <input type="hidden" name="is_current" value="0">
            <input type="checkbox" name="is_current" id="is_current" value="1"
                   {{ old('is_current', $experience->is_current ?? false) ? 'checked' : '' }}
                   style="width:16px;height:16px;accent-color:var(--admin-purple);">
            <label for="is_current" class="admin-label" style="margin:0;cursor:pointer;">Currently active</label>
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Description</label>
            <textarea name="description" class="admin-textarea" rows="4">{{ old('description', $experience->description ?? '') }}</textarea>
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Technologies</label>
            <input type="text" name="technologies" class="admin-input"
                   value="{{ old('technologies', implode(', ', $experience->technologies ?? [])) }}"
                   placeholder="Laravel, Arduino, Python">
            <div class="form-hint">Comma-separated</div>
        </div>

        <div class="admin-form-group">
            <label class="admin-label">Link / URL</label>
            <input type="url" name="link" class="admin-input"
                   value="{{ old('link', $experience->link ?? '') }}">
        </div>

        <div style="display:flex;gap:1rem;">
            <button type="submit" class="btn-admin primary" style="padding:.65rem 1.5rem;">
                {{ isset($experience) ? 'Save Changes' : 'Add Experience' }}
            </button>
            <a href="{{ route('admin.experiences.index') }}" class="btn-admin secondary" style="padding:.65rem 1.5rem;">Cancel</a>
        </div>
    </form>
</div>

@endsection