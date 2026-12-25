<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiEvaluation extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'designation', 'experience_years',
        'ai_score', 'ip_location', 'utr_number', 'payment_status',
        'suitability_summary',
    ];
}
