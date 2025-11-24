<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompagniePasswordReset extends Model
{
    use HasFactory;
    protected $table = "compagnie_password_resets";
    protected $guarded = ['id'];
    public $timestamps = false;
}
