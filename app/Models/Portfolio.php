<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'full_description',
        'category_id', 'technologies_used', 'project_type',
        'project_url', 'github_url', 'thumbnail_image',
        'gallery_images', 'status', 'sort_order', 'is_featured',
    ];

    protected $casts = [
        'technologies_used' => 'array',
        'gallery_images'    => 'array',
        'is_featured'       => 'boolean',
    ];

    // ── Boot: auto-generate slug ───────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    // ── Relationships ──────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, string $slug)
    {
        if ($slug === 'all' || empty($slug)) {
            return $query;
        }
        return $query->whereHas('category', fn($q) => $q->where('slug', $slug));
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('created_at');
    }

    // ── Accessors ──────────────────────────────────────────────────

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail_image && file_exists(public_path('storage/' . $this->thumbnail_image))) {
            return asset('storage/' . $this->thumbnail_image);
        }
        return asset('images/placeholder.jpg');
    }

    public function getGalleryUrlsAttribute(): array
    {
        if (!$this->gallery_images) return [];
        return array_map(fn($img) => asset('storage/' . $img), $this->gallery_images);
    }

    public function getTechBadgesAttribute(): array
    {
        return $this->technologies_used ?? [];
    }
}