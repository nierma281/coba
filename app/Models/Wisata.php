<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content',
        'category', 'author', 'image_url',
        'published_date', 'read_time'
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }
}