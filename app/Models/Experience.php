<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'title', 'organization', 'description', 'type',
        'start_date', 'end_date', 'is_current',
        'technologies', 'link', 'sort_order', 'is_visible',
    ];

    protected $casts = [
        'technologies' => 'array',
        'is_current'   => 'boolean',
        'start_date'   => 'date',
        'end_date'     => 'date',
        'is_visible'   => 'boolean',
    ];

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('start_date');
    }

    public function getDateRangeAttribute(): string
    {
        $start = $this->start_date?->format('M Y') ?? '';
        $end   = $this->is_current ? 'Present' : ($this->end_date?->format('M Y') ?? '');
        return $start && $end ? "$start – $end" : $start;
    }
}