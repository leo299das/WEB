<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyCampaign extends Model
{
    protected $fillable = [
        'agency_client_id', 'name', 'platform', 'budget', 'spent',
        'impressions', 'clicks', 'leads_generated', 'status', 'start_date', 'end_date',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'spent' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(AgencyClient::class, 'agency_client_id');
    }

    public function getCplAttribute(): ?float
    {
        return $this->leads_generated > 0 ? round((float) $this->spent / $this->leads_generated, 2) : null;
    }
}
