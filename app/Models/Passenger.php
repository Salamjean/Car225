<?php

namespace App\Models;

use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
    use HasFactory;

    protected $casts = [
        'source_destination' => 'array',
        'seats' => 'array'
    ];

    protected $appends = ['photo'];

    public function fullName()
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    public function getPhotoAttribute()
    {
        return $this->where('status', 0);
    }

    public function scopePending()
    {
        return $this->where('status', 2);
    }

    public function scopeBooked()
    {
        return $this->where('status', 1);
    }

    public function scopeRejected()
    {
        return $this->where('status', 0);
    }

    public function getFullnameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }


    public function trip()
    {
        return $this->belongsTo(Trip::class, 'trip_id', 'id');
    }

    public function pickup()
    {
        return $this->belongsTo(Counter::class, 'pickup_point');
    }

    public function drop()
    {
        return $this->belongsTo(Counter::class, 'dropping_point');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }

    public function bookedTicket()
    {
        return $this->hasOne(BookedTicket::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'personal_id', 'id');
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }


}

