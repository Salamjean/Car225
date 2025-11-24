<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Personal extends Authenticatable
{
    use HasFactory;

    protected $hidden = [
        'username',
        'password',
        'remember_token',
    ];

    public function scopeActive(){
        return $this->where('status', 0);
    }


    public function compagnie()
    {
        return $this->belongsTo(Compagnie::class, 'compagnie_id', 'id');
    }
}
