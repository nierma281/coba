<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'country', 'continent', 'slug', 'description',
        'highlights', 'best_time_to_visit', 'currency', 'language',
        'image_url', 'featured_image', 'gallery'
    ];

    protected $casts = [
        'gallery' => 'array'
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }
}