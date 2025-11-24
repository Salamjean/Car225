<?php

namespace App\Http\Controllers\api;

use Carbon\Carbon;
use App\Models\Trip;
use App\Models\User;
use App\Models\Payment;
use App\Models\Compagnie;
use App\Models\Passenger;
use App\Models\Promotion;
use App\Models\BookedPlace;
use App\Models\TicketPrice;
use App\Models\BookedTicket;
use Illuminate\Http\Request;
use App\Models\PromotionItem;
use App\Http\Controllers\Wave;
use App\Models\UserNotification;
use App\Models\VerificationPayment;
use App\Repositories\SMSRepository;
use App\Http\Controllers\Controller;
use App\Models\CompagnieNotification;

class PaymentForWaveController extends Controller
{

    public function wavePayment(Request $request, $id)
    {
        $attrs = $request->validate([
            'amount' => 'required|integer',
            'seats' => 'required|integer',
            'date_of_journey' => 'required|date',
            'first_name' => 'required|array',
            'last_name' => 'required|array',
            'mobile' => 'required|array',
        ]);

        foreach ($request->mobile as $key => $value) {
            if (!(strlen($value) === 10))
                return response([
                    'status' => 'error',
                    'message ' => 'Numéro de téléphone invalide.'
                ], 403);
        }

        $attrs['trip_id'] = $id;

        $resp = (new Wave())->requestForPayment(10);
        //$resp = (new Wave())->requestForPayment($attrs['amount']);

        $verif = new VerificationPayment();
        $verif->wave_id = $resp['_id'];
        $verif->trips_id = $id;
        $verif->amount = $attrs['amount'];
        $verif->seats = $attrs['seats'];
        $verif->save();

        return response([
            'status' => 'success',
            'data ' => [
                'wave' => $resp,
                'data' => $attrs,
            ]
        ], 200);
    }

    //AjaxRequest
    public function verification($id)
    {

        $resp = (new Wave())->getTransactionStatus($id);

        if ($resp && isset($resp->payment_status))
            $message = $resp->checkout_status;
        else
            $message = 'no-found';

        return response([
            'status' => 'success',
            'message ' => $message
        ], 200);
    }

    public function validationPaiement(Request $request)
    {

        $attrs = $request->validate([
            'id' => 'required|exists:verification_payments,wave_id',
            'trip_id' => 'required|exists:trips,id',
            'amount' => 'required|integer',
            'seats' => 'required|integer',
            'date_of_journey' => 'required|date',
            'first_name' => 'required|array',
            'last_name' => 'required|array',
            'mobile' => 'required|array',
        ]);

        $verif = VerificationPayment::where('wave_id', $attrs['id'])->where('status', 'pending')->first();

        if (!$verif)
            return response(['status' => 'error', 'message' => 'Erreur 401'], 403);

        $verif->status = 'success';
        $verif->save();

        $resp = (new Wave())->getTransactionStatus($attrs['id']);

        if (!($resp && isset($resp->checkout_status) && $resp->checkout_status == 'complete'))
        return response(['status' => 'error', 'message' => 'Erreur 402'], 403);

        //comparaison des dates
        $date_of_journey  = Carbon::parse($request->date_of_journey);
        $today            = Carbon::today()->format('Y-m-d');
        if ($date_of_journey->format('Y-m-d') < $today)
            return response(['status' => 'error', 'message' => 'La date du voyage ne peut pas être antérieure à la date d\'aujourd\'hui.'], 403);

        $dayOff =  $date_of_journey->format('w');


        $trip   = Trip::findOrFail($attrs['trip_id']);
        $route              = $trip->route;
        $stoppages          = $trip->route->stoppages;
        $source_pos         = array_search($trip->startFrom->id, $stoppages);
        $destination_pos    = array_search($trip->endTo->id, $stoppages);

        //verification sur la date
        if (!empty($trip->day_off))
            if (in_array($dayOff, $trip->day_off)) {
                return response([
                    'status' => 'error',
                    'message ' => 'Pas de voyage disponible dans cette compagnie le ' . $date_of_journey->format('d-m-Y') . ' de ' . Carbon::parse($trip->schedule->start_from)->format('H:m') . ' à ' . Carbon::parse($trip->schedule->end_at)->format('H:m') . '.'
                ], 403);
            }

        //verification sur l'heure de voayge
        if ($date_of_journey->format('Y-m-d') == $today && Carbon::parse($trip->schedule->end_at)->format('H:i') <= Carbon::today()->format('H:i'))
        return response([
            'status' => 'error',
            'message ' => 'Voyage déja en cours de préparation désolé!'
        ], 403);

        //verification du depart et l'arriver
        $startPoint = array_search($trip->start_from, array_values($trip->route->stoppages));
        $endPoint = array_search($trip->end_to, array_values($trip->route->stoppages));

        if ($startPoint < $endPoint) {
            $reverse = false;
        } else {
            $reverse = true;
        }

        if (!$reverse) {
            $can_go = ($source_pos < $destination_pos) ? true : false;
        } else {
            $can_go = ($source_pos > $destination_pos) ? true : false;
        }

        if (!$can_go)
            return response([
                'status' => 'error',
                'message ' => 'Sélectionnez correctement le point de départ et le point d\'arriver'
            ], 403);


        //verification du prix du ticket
        $sdArray     = ['' . $trip->startFrom->id . '', '' . $trip->endTo->id . ''];
        $ticketPrice = TicketPrice::where('vehicle_id', $trip->vehicle->id)->where('vehicle_route_id', $route->id)->first();
        $getPrice    = $ticketPrice->prices()

            ->where('source_destination', json_encode($sdArray))
            ->orWhere('source_destination', json_encode(array_reverse($sdArray)))
            ->first();

        if (!$getPrice)
            return response([
                'status' => 'error',
                'message ' => 'Selection invalide'
            ], 403);

        //reservation par jour
        $place = BookedPlace::where('date_of_journey', Carbon::parse($request->date_of_journey)->format('Y-m-d'))
        ->where('trip_id', $trip->id)
            ->where('hour_start_of_journey', Carbon::parse($trip->schedule->start_from)->format('H:i'))
            ->where('hour_end_of_journey', Carbon::parse($trip->schedule->end_at)->format('H:i'))
            ->first();

        if ($place) {

            $restante = $place->nb_remaining;

            if ($restante < $request->seats) {
                if ($restante == 0)
                    return response([
                        'status' => 'error',
                        'message ' => 'Plus de place disponible pour la journée.'
                    ], 403);
                return response([
                    'status' => 'error',
                    'message ' => 'Le nombre de place restante de la journée du ' . Carbon::parse($place->date_of_journey)->format('d-m-Y') . ' de ' . Carbon::parse($place->hour_start_of_journey)->format('H:i') . ' à ' . Carbon::parse($place->hour_end_of_journey)->format('H:i') . ' est : ' . $place->nb_remaining . '.'
                ], 403);
            }

            $place->nb_remaining = $place->nb_remaining - $request->seats;
            $place->save();
        } else {

            $restante = $trip->reserved_seat;

            if ($restante < $request->seats)
                return response([
                    'status' => 'error',
                    'message ' => 'Le maximun de place dans le car est $restante.'
                ], 403);

            $new_place = new BookedPlace();
            $new_place->nb_seat = $trip->reserved_seat;
            $new_place->nb_remaining = $trip->reserved_seat - $request->seats;
            $new_place->date_of_journey = Carbon::parse($request->date_of_journey)->format('Y-m-d');
            $new_place->hour_start_of_journey = Carbon::parse($trip->schedule->start_from)->format('H:i');
            $new_place->hour_end_of_journey = Carbon::parse($trip->schedule->end_at)->format('H:i');
            $new_place->trip_id = $trip->id;
            $new_place->compagnie_id = $trip->compagnie->id;
            $new_place->save();
        }

        //crée le passager
        $i = 0;
        $pnr_numberP = 'P-' . $trip->compagnie->single . getTrx(6);
        $pnr_numberT = 'T-' . $trip->compagnie->single . getTrx(6);
        while ($i < $request->seats) {

            $passenger = new Passenger();
            $passenger->reference =  $pnr_numberP . $i;
            $passenger->user_id =  auth()->user()->id;
            $passenger->first_name = $request->first_name[$i];
            $passenger->last_name = $request->last_name[$i];
            $passenger->date_of_journey = Carbon::parse($request->date_of_journey)->format('Y-m-d');
            $passenger->person_sos = auth()->user()->person_sos;
            $passenger->mobile_person_sos = auth()->user()->mobile_person_sos;
            $passenger->mobile = $request->mobile[$i];
            $passenger->trip_id = $trip->id;
            $passenger->source_destination = ['' . $trip->startFrom->id . '', '' . $trip->endTo->id . ''];
            $passenger->pickup_point = '' . $trip->startFrom->id . '';
            $passenger->dropping_point = '' . $trip->endTo->id . '';
            $passenger->compagnie_id = $trip->compagnie->id;
            $passenger->ticket_count = 1;
            $passenger->unit_price = applyTransferFeeAndPromotion($trip->compagnie->id, $getPrice->price + bonusKKs());
            $passenger->sub_total = applyTransferFeeAndPromotion($trip->compagnie->id, $getPrice->price + bonusKKs());
            $passenger->status = 1;

            if (promotion($trip->compagnie_id)) {
                $promotion = Promotion::where('status', '1')->first();
                if (PromotionItem::whereCompagnieId($trip->compagnie_id)->wherePromotionId($promotion->id)->exists()) {
                    if ($promotion->amount_user_by_trip < (PromotionItem::whereCompagnieId($trip->compagnie_id)->wherePromotionId($promotion->id)->first())->amount_stay) {
                        $passenger->promotion_id = $promotion->id;

                        $item = PromotionItem::whereCompagnieId($trip->compagnie_id)->wherePromotionId($promotion->id)->first();
                        $item->amount_used += $promotion->amount_user_by_trip;
                        $item->amount_stay -= $promotion->amount_user_by_trip;
                        $item->save();

                        $controller = true;
                        foreach ($promotion->items as $key => $value) {
                            if ($value->total_amount != $value->amount_user)
                                $controller = false;
                        }
                        if ($controller) {
                            $promotion->status = '2';
                            $promotion->save();
                        }
                    }
                }
            }

            $passenger->save();

            $ticket = new BookedTicket();
            $ticket->reference = $pnr_numberT . $i;
            $ticket->passenger_id = $passenger->id;
            $ticket->save();

            $i++;

            (new SMSRepository($passenger->mobile, "$passenger->reference"))->send();
        }

        //paiement
        $dateP = date('Y-m-d');
        $hourP = date('H:i');

        $payment = new Payment();
        $payment->amount = $resp->amount;
        $payment->currency = $resp->currency;
        $payment->status = 'ACCEPTED';
        $payment->payment_method = 'WAVECI';
        $payment->description = 'Ticket';
        $payment->metadata = '';
        $payment->operator_id = $resp->id;
        $payment->reference = $resp->transaction_id;
        $payment->date_payment = $dateP;
        $payment->hour_payment = $hourP;
        $payment->payment_date = $resp->when_completed;
        $payment->user_id = auth()->user()->id;
        $payment->compagnie_id = $trip->compagnie->id;
        $payment->save();

        //user point
        $user = User::find(auth()->id());

        $bonus = bonusKKs();

        if ($bonus > 0) {
            $user->point += intval($bonus * 0.25) * $request->seats;
            $user->total_point += intval($bonus * 0.25) * $request->seats;
            $user->save();

            $notif = new UserNotification();
            $notif->user_id = $user->id;
            $notif->title = 'Bonus parrainage';
            $notif->description = 'Vous avez obtenu(e) ' . intval($bonus * 0.25) * $request->seats . 'points pour l\'achat de billet. Car225 vous rémercie pour votre fidélité.';
            $notif->save();
        }

        if ($user->sponsorship_verif == 'active' && $user->sponsorship_id) {

            $sponsor = User::find($user->sponsorship_id);

            if ($sponsor) {
                $sponsor->point += bonusParrainage();
                $sponsor->total_point += bonusParrainage();
                $sponsor->save();

                $notif = new UserNotification();
                $notif->user_id = $sponsor->id;
                $notif->title = 'Bonus parrainage';
                $notif->description = 'Vous avez obtenu(e) ' . bonusParrainage() . 'points pour le parrainage de M/Mme ' . $user->firstname . ' ' . $user->lastname . '.';
                $notif->save();
            }

            $user->sponsorship_verif = 'expiry';
            $user->save();
        }

        //compagnie
        $compagnie = Compagnie::find($trip->compagnie->id);

        $compagnie->balance = $compagnie->balance + $payment->amount;
        $compagnie->save();

        $compagnieNotification = new CompagnieNotification();
        $compagnieNotification->compagnie_id = $trip->compagnie->id;
        $compagnieNotification->user_id = auth()->user()->id;
        $compagnieNotification->title = "$request->seats nouvelles reservations effectué";
        $compagnieNotification->click_url = urlPath('compagnie.passenger.all');
        $compagnieNotification->save();

        $messageReturn = $request->seats > 1 ? 'Billets reservés avec succès.'  : 'Billet réservé avec succès';

        return response([
            'status' => 'sucess',
            'message ' =>  $messageReturn
        ], 200);
    }
}
