<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'cover_image',
        'excerpt', 'content', 'status', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
