<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EconomicIndicator extends Model
{
    protected $fillable = [
        'country_id',
        'gdp',
        'inflation_rate',
        'interest_rate',
        'unemployment_rate',
        'data_year'
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}