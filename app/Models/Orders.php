<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'trip_id',
        'qty',
        'total_price',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(Users::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trips::class);
    }
}
