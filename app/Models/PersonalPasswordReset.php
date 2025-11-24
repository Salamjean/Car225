<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalPasswordReset extends Model
{
    protected $table = "personal_password_resets";
    protected $guarded = ['id'];
    public $timestamps = false;
}
