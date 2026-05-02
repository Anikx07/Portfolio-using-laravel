<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'sort_order'];

    // ── Relationships ──────────────────────────────────────────────

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }

    public function publishedPortfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class)
                    ->where('status', 'published')
                    ->orderBy('sort_order');
    }

    // ── Scopes ─────────────────────────────────────────────────────

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}