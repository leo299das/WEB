<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiBuilder extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'target_role',
        'utr_number', 'payment_status', 'status', 'notes',
    ];
}
