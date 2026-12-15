<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Newspaper clippings, press releases, and media features shown in the homepage
 * Media Coverage section (before Gallery Highlights) and managed in Admin > Manage Media Coverage.
 */
class MediaCoverage extends Model
{
    protected $fillable = [
        'title',
        'media_name',
        'published_date',
        'description',
        'image',
        'link',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'published_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeShown($query)
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_date')
            ->orderByDesc('id');
    }
}
