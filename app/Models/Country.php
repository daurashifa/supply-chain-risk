<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
        'name',
        'iso_code',
        'capital',
        'currency',
        'currency_code',
        'region',
        'subregion',
        'population',
        'latitude',
        'longitude',
        'flag_url'
    ];

    public function getCodeAttribute()
    {
        return $this->attributes['iso_code'] ?? $this->attributes['code'] ?? null;
    }

    public function economicIndicators(): HasMany
    {
        return $this->hasMany(EconomicIndicator::class);
    }
}