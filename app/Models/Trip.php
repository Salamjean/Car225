<?php

namespace App\Models;

use App\Models\BookedPlace;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Compagnie;

class Trip extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    protected $casts = [
        'day_off' => 'array'
    ];

    protected $fillable = [
        'compagnie_id'
    ];

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'personal_id', 'id');
    }

    public function compagnie(){
        return $this->belongsTo(Compagnie::class, 'compagnie_id', 'id');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'id');
    }

    public function route(){
        return $this->belongsTo(VehicleRoute::class ,'vehicle_route_id', 'id' );
    }

    public function schedule(){
        return $this->belongsTo(Schedule::class, 'schedule_id', 'id');
    }

    public function startFrom(){
        return $this->belongsTo(Counter::class, 'start_from', 'id');
    }

    public function endTo(){
        return $this->belongsTo(Counter::class, 'end_to', 'id');
    }

    public function startFromStation()
    {
        return $this->belongsTo(Station::class, 'station_start_from', 'id');
    }

    public function endToStation()
    {
        return $this->belongsTo(Station::class, 'station_end_to', 'id');
    }

    public function assignedVehicle(){
        return $this->hasOne(AssignedVehicle::class);
    }

    public function places(){
        return $this->hasMany(BookedPlace::class);
    }

    public function passengers(){
        return $this->hasMany(Passenger::class);
    }

    //scope

    public function scopeActive(){
        return $this->where('status', 1);
    }
}
