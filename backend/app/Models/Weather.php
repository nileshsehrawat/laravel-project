<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Location;

class Weather extends Model
{
    protected $fillable = [
        'location_id',
        'temperature',
        'humidity',
        'wind_speed',
        'precipitation',
    ];

    public $timestamps = false;

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
