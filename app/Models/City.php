<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    use HasFactory;

    public function compagnies()
    {
        return $this->hasMany(Compagnie::class);
    }

    public function countrie()
    {
        return $this->belongsTo(Countrie::class, 'countrie_id', 'id');
    }

}
