<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalLogin extends Model
{
    use HasFactory;

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'personal_id', 'id');
    }

    public function compagnie()
    {
        return $this->belongsTo(Compagnie::class, 'compagnie_id', 'id');
    }
}
