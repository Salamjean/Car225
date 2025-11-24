<?php

namespace App\Models;

use App\Models\Compagnie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Promotion extends Model
{
    use HasFactory;
    protected $fillable = [
        'status',
    ];
    //scope active
    public function scopeActive(){
        return $this->where('status', 1);
    }
    public function items()
    {
        return $this->hasMany(PromotionItem::class);
    }

    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }
}
