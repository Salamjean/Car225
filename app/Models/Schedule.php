<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function personal(){
        return $this->belongsTo(Personal::class, 'personal_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Compagnie::class, 'compagnie_id', 'id');
    }


}
