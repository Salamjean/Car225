<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalNotification extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(Personal::class, 'personal_id', "id");
    }

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'personal_id', "id");
    }
}
