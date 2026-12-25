<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentCalendarItem extends Model
{
    protected $fillable = [
        'agency_client_id', 'title', 'platform', 'content_type',
        'publish_date', 'status', 'owner', 'asset_link', 'caption_notes',
    ];

    protected $casts = [
        'publish_date' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(AgencyClient::class, 'agency_client_id');
    }
}
