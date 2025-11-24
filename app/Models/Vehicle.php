<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    protected $casts = [
        'deck_seats' => 'object',
        'facilities' => 'array'
    ];

    public function vehicles(){
        return $this->hasMany(Vehicle::class);
    }

    public function activeVehicles(){
        return $this->hasMany(Vehicle::class)->where('status', 1);
    }

    public function price(){
        return $this->hasOne(TicketPrice::class);
    }

    //scope active
    public function scopeActive(){
        return $this->where('status', 1);
    }

    public function company()
    {
        return $this->belongsTo(Compagnie::class, 'compagnie_id', 'id');
    }

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'personal_id', 'id');
    }
}
