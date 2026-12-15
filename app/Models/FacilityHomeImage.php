<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Custom homepage card image overrides for the "Our Facilities" section,
 * keyed by facility slug from resources/data/facilities.php.
 */
class FacilityHomeImage extends Model
{
    protected $fillable = [
        'slug',
        'home_image',
        'home_pos',
    ];
}
