<?php

namespace App\Http\Controllers\Compagnie;

use App\Http\Controllers\Controller;
use App\Models\BookedTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageUsersController extends Controller
{
    public function detail($id)
    {
        $user = User::findOrFail($id);
        $booked = BookedTicket::where('user_id', $user->id)->where('compagnie_id', Auth::guard('compagnie')->user()->id)->get();
        $pageTitle = "Historique de réservation de M/Mme. $user->firstname $user->lastname";
        return view('compagnie.user', compact('pageTitle', 'user', 'booked'));
    }
}

