<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstallmentBankSetting extends Model
{
    protected $fillable = [
        'bank_key',
        'label',
        'is_enabled',
        'annual_interest_rate',
        'is_zero_percent',
        'commission_amount',
        'commission_included_in_payment',
        'allowed_terms',
        'sort_order',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_zero_percent' => 'boolean',
        'commission_included_in_payment' => 'boolean',
        'annual_interest_rate' => 'float',
        'commission_amount' => 'float',
        'allowed_terms' => 'array',
    ];
}
