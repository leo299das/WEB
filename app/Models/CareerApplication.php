<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CareerApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'role', 'training_course', 'name', 'email', 'phone',
        'city', 'experience', 'graduation_degree', 'training_mode',
        'interested_in_ppo', 'portfolio_url', 'resume_original_name',
        'resume_path', 'note', 'status', 'interview_score',
        'interviewer_notes', 'interview_at',
    ];

    protected $casts = [
        'interested_in_ppo' => 'boolean',
        'interview_at' => 'datetime',
    ];
}
