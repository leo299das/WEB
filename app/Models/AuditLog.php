<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 'actor_name', 'action', 'target_type',
        'target_id', 'details', 'ip_address',
    ];

    public static function record(string $action, ?string $targetType = null, mixed $targetId = null, ?string $details = null): void
    {
        static::create([
            'user_id' => Auth::id(),
            'actor_name' => Auth::user()?->name ?? 'System',
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId !== null ? (string) $targetId : null,
            'details' => $details,
            'ip_address' => request()?->ip(),
        ]);
    }
}
