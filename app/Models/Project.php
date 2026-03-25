<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'client',
        'category',
        'excerpt',
        'content',
        'image',
        'video',
        'year',
        'challenge',
        'solution',
        'results',
        'technologies',
        'order_index',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'results' => 'array',
        'technologies' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];
}
