<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = "transactions";

    protected  $guarded = ['id'];
    public function compagnie()
    {
        return $this->belongsTo(Compagnie::class, 'compagnie_id', 'id');
    }

}
