<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppiChatLog extends Model
{
    protected $fillable = [
        'session_id', 'topic', 'user_message', 'bot_reply',
        'ip_address', 'captured_lead',
    ];

    protected $casts = ['captured_lead' => 'boolean'];
}
