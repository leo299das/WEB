<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstagramPost extends Model
{
    protected $fillable = [
        'image_path', 'category', 'tag', 'caption', 'likes_label',
        'posted_label', 'permalink', 'sort_order', 'is_visible',
    ];

    protected $casts = ['is_visible' => 'boolean'];
}
