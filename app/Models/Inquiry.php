<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inquiry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'company',
        'service_interest', 'source_page', 'utm_source',
        'message', 'internal_notes', 'metadata', 'status',
        'assigned_to', 'follow_up_date', 'estimated_value',
    ];

    protected $casts = [
        'metadata' => 'array',
        'follow_up_date' => 'date',
        'estimated_value' => 'decimal:2',
    ];
}
