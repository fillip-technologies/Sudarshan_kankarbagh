<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// A job card on the Careers page (/careers). Managed in Admin > Career Openings.
class CareerOpening extends Model
{
    protected $fillable = ['title', 'subtitle', 'eligibility', 'icon', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    // Icons the admin can pick for a card (Font Awesome class => label)
    public const ICONS = [
        'fa-chalkboard-user' => 'Teacher at board',
        'fa-shapes' => 'Shapes (pre-primary)',
        'fa-book-open' => 'Book',
        'fa-graduation-cap' => 'Graduation cap',
        'fa-flask' => 'Science',
        'fa-calculator' => 'Maths',
        'fa-laptop-code' => 'Computer',
        'fa-palette' => 'Art',
        'fa-music' => 'Music',
        'fa-person-running' => 'Sports',
        'fa-briefcase' => 'Office / admin',
    ];

    // Eligibility text as a list (one point per line, blank lines skipped)
    public function points(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->eligibility))));
    }

    public function scopeShown($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
