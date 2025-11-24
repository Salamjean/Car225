<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompagnieNotification extends Model
{
    use HasFactory;

    public function user()
    {
    	return $this->belongsTo(User::class);
    }

    public function bookedticket()
    {
        return $this->belongsTo(BookedTicket::class, 'booked_ticket_id', 'id');
    }
}
