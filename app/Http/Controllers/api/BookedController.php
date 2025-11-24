<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Wave;
use App\Models\BookedPlace;
use App\Models\BookedTicket;
use App\Models\Compagnie;
use App\Models\CompagnieNotification;
use App\Models\Passenger;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\PromotionItem;
use App\Models\TicketPrice;
use App\Models\Trip;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\VerificationPayment;
use App\Sms\SMSTemplate;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookedController extends Controller
{
    public function verifyDate(Request $request)
    {

        $request->validate([
            'date' => 'required|date',
            'trip_id' => 'required|exists:trips,id',
            'nbplace' => 'required|integer'
        ]);

        $trip = Trip::findOrFail($request->trip_id);

        $place = BookedPlace::where('date_of_journey', Carbon::parse($request->date)->format('Y-m-d'))
        ->where('trip_id', $trip->id)
            ->where('hour_start_of_journey', Carbon::parse($trip->schedule->start_from)->format('H:i'))
            ->where('hour_end_of_journey', Carbon::parse($trip->schedule->end_at)->format('H:i'))
            ->first();

        //verification sur l'heure de voayge
        $hour = '';
        if (Carbon::parse($request->date)->format('Y-m-d') == Carbon::today()->format('Y-m-d') && Carbon::parse($trip->schedule->end_at)->format('H:i') <= Carbon::today()->format('H:i')) {
            $hour = 'Voyage en cours de preparation désolé.';
        }

        if (!$request->nbplace || $request->nbplace == '' || $request->nbplace == 0) {


            if ($place) {

                return response()->json([
                    'message' => 'OK',
                    'nb' => $place->nb_remaining,
                    'status' => 'success',
                ], 200);
            } else {

                return response()->json([
                    'message' => 'OK',
                    'nb' => $trip->reserved_seat,
                    'status' => 'success',
                ], 200);
            }
        } else {

            if ($place) {

                if ($place->nb_remaining == 0) {
                    return response([
                        'message' => 'Tout les billets ont été réservés.',
                        'nb' => $place->nb_remaining,
                        'status' => 'error',
                    ], 403);
                }

                if ($request->nbplace > $place->nb_remaining) {
                    return response([
                        'message' => 'Le nombre de place disponible est inferieur au nombre de place que vous avez renseigner. ',
                        'nb' => $place->nb_remaining,
                        'status' => 'error',
                    ], 403);
                }

                return response([
                    'message' => 'Billet(s) disponible(s).',
                    'nb' => $place->nb_remaining,
                    'status' => 'success',
                ], 200);
            } else {

                if ($request->nbplace  <= $trip->reserved_seat) {

                    return response([
                        'message' => 'Billet(s) disponible(s).',
                        'nb' => $trip->reserved_seat,
                        'status' => 'success',
                    ], 200);
                } else {

                    return response([
                        'message' => "Reste de billets pour ce voyage : $trip->reserved_seat. ",
                        'nb' => $trip->reserved_seat,
                        'status' => 'error',
                    ], 200);
                }
            }
        }
    }

}
