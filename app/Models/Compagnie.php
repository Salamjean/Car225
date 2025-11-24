<?php

namespace App\Models;

use App\Models\Trip;
use App\Models\Vehicle;
use App\Models\Schedule;
use App\Models\FleetType;
use App\Models\Promotion;
use App\Models\SeatLayout;
use App\Models\TicketPrice;
use App\Models\VehicleRoute;
use App\Models\AssignedVehicle;


use App\Models\TicketPriceByStoppage;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Compagnie extends Authenticatable
{
    protected $guarded = ['id'];

    protected $hidden = [
        'username',
        'password',
        'remember_token',
    ];

    //scope active
    public function scopeActive(){
        return $this->where('status', 1);
    }

    public function sieges()
    {
        return $this->hasMany(SeatLayout::class);
    }

    public function compagnieBank()
    {
        return $this->hasOne(CompagnieBank::class);
    }

    public function fleettypes()
    {
        return $this->hasMany(FleetType::class);
    }

    public function scopeBanned()
    {
        return $this->where('status', 0);
    }

    public function login_logs()
    {
        return $this->hasMany(UserLogin::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function vehicules()
    {
        return $this->hasMany(Vehicule::class);
    }

    public function vehiculeroutes()
    {
        return $this->hasMany(VehicleRoute::class);
    }

    public function schedules ()
    {
        return $this->hasMany(Schedule::class);
    }

    public function ticketprices ()
    {
        return $this->hasMany(TicketPrice::class);
    }

    public function trips ()
    {
        return $this->hasMany(Trip::class);
    }

    public function transactions ()
    {
        return $this->hasMany(Transaction::class);
    }

    public function assignedvehicle ()
    {
        return $this->hasMany(AssignedVehicle::class);
    }

    public function promotions(){
        return $this->belongsToMany(Promotion::class, 'compagnie_promotions');
    }
}
