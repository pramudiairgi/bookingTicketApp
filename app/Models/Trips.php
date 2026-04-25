<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trips extends Model
{
    use HasFactory;

    protected $fillable = [
        'origin_id',
        'destination_id',
        'bus_name',
        'departure_time',
        'price',
        'available_seats',
    ];

    public function origin()
    {
        return $this->belongsTo(Locations::class, 'origin_id');
    }
    public function destination()
    {
        return $this->belongsTo(Locations::class, 'destination_id');
    }
}
