<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Models\BookedTicket;
use App\Models\Compagnie;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageUsersController extends Controller
{
    public function detail($id)
    {
        $user = User::findOrFail($id);
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $booked = BookedTicket::where('user_id', $user->id)->where('compagnie_id', $compagnie->id)->get();
        $pageTitle = "Historique de réservation de M/Mme. $user->firstname $user->lastname";
        return view('personal.user', compact('pageTitle', 'user', 'booked'));
    }
}

