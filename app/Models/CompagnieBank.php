<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompagnieBank extends Model
{
    use HasFactory;

    public function compagnie()
    {
        return $this->belongsTo(Compagnie::class, 'compagnie_id', 'id');
    }
}
