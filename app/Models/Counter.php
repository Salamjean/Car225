<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    protected $guarded = ['id'];

    //scope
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

    public function scopeRouteStoppages($query, $array)
    {
        return $query->whereIn('id', $array)
        ->orderByRaw("field(id,".implode(',',$array).")")->get();
    }

    public function stations()
    {
        return $this->hasMany(Station::class);
    }
}
