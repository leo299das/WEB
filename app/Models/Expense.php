<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'type', 'title', 'category', 'amount',
        'gst_rate', 'gst_type', 'gst_amount', 'is_itc_eligible', 'sac_hsn',
        'payment_method', 'office', 'vendor', 'reference_no',
        'txn_date', 'notes', 'recorded_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'is_itc_eligible' => 'boolean',
        'txn_date' => 'date',
    ];
}
