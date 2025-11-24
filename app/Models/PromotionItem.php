<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionItem extends Model
{
    use HasFactory;

    public function compagnie()
    {
        return $this->belongsTo(Compagnie::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    
}
