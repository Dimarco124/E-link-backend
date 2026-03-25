<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'category',
        'author',
        'author_details',
        'tags',
        'read_time',
        'is_featured',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'author_details' => 'array',
        'tags' => 'array',
    ];
}
