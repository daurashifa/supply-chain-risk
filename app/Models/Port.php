<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
    protected $fillable = [
        'world_port_index',
        'region_name',
        'main_port_name',
        'alternate_port_name',
        'unlocode',
        'country',
        'latitude',
        'longitude',
    ];
}