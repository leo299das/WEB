<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOpening extends Model
{
    protected $fillable = [
        'title', 'team', 'location', 'type', 'experience', 'summary', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
