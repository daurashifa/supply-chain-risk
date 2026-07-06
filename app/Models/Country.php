<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
        'name',
        'currency',
        'region'
    ];

    public function economicIndicators(): HasMany
    {
        return $this->hasMany(EconomicIndicator::class);
    }
}