<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgencyClient extends Model
{
    protected $fillable = [
        'name', 'industry', 'contact_name', 'contact_phone',
        'instagram_handle', 'website_url', 'monthly_retainer',
        'services_scope', 'account_manager', 'status', 'renewal_date', 'notes',
    ];

    protected $casts = [
        'monthly_retainer' => 'decimal:2',
        'renewal_date' => 'date',
    ];

    public function campaigns(): HasMany
    {
        return $this->hasMany(AgencyCampaign::class);
    }

    public function calendarItems(): HasMany
    {
        return $this->hasMany(ContentCalendarItem::class);
    }
}
