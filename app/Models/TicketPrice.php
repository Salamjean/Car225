<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketPrice extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function vehicle(){
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'id');
    }

    public function personal(){
        return $this->belongsTo(Personal::class, 'personal_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Compagnie::class, 'compagnie_id', 'id');
    }


    public function route(){
        return $this->belongsTo(VehicleRoute::class , 'vehicle_route_id');
    }

    public function prices(){
        return $this->hasMany(TicketPriceByStoppage::class);
    }
}
