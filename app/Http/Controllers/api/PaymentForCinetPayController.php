<?php

namespace App\Http\Controllers\api;

use Carbon\Carbon;
use App\Models\Trip;
use App\Models\User;
use CinetPay\CinetPay;
use App\Models\Payment;
use App\Sms\SMSTemplate;
use App\Models\Compagnie;
use App\Models\Passenger;
use App\Models\Promotion;
use App\Models\BookedPlace;
use App\Models\TicketPrice;
use App\Models\BookedTicket;
use Illuminate\Http\Request;

use App\Models\PromotionItem;
use App\Models\UserNotification;
use App\Repositories\SMSRepository;
use App\Http\Controllers\Controller;
use App\Models\CompagnieNotification;

class PaymentForCinetPayController extends Controller
{

    public function notify(Request $request)
    {

        $attrs = $request->validate([
            'user_id' => 'required|exists:users,id',
            'trip_id' => 'required|exists:trips,id',
            'amount' => 'required|integer',
            'seats' => 'required|integer',
            'date_of_journey' => 'required|date',
            'first_name' => 'required|array',
            'last_name' => 'required|array',
            'mobile' => 'required|array',
            'cpm_trans_id' => 'required',
        ]);
        try {

            $user = User::find($attrs['user_id']);

            if (!$user)
                return response(['message' => 'Utilisateur introuvable.'], 403);

            $apikey = config('cinetpay.api_key');
            $cpm_site_id = config('cinetpay.site_id');
            $cp = new CinetPay($cpm_site_id, $apikey);

            // Reprise exacte des bonnes données chez CinetPay
            $cp->setTransId($attrs['cpm_trans_id'])->getPayStatus();
            if ($cp->isValidPayment()) {

                //comparaison des dates
                $date_of_journey  = Carbon::parse($attrs['date_of_journey']);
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
                $place = BookedPlace::where('date_of_journey', Carbon::parse($attrs['date_of_journey'])->format('Y-m-d'))
                    ->where('trip_id', $trip->id)
                    ->where('hour_start_of_journey', Carbon::parse($trip->schedule->start_from)->format('H:i'))
                    ->where('hour_end_of_journey', Carbon::parse($trip->schedule->end_at)->format('H:i'))
                    ->first();

                if ($place) {

                    $restante = $place->nb_remaining;

                    if ($restante < $attrs['seats']) {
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

                    $place->nb_remaining = $place->nb_remaining - $attrs['seats'];
                    $place->save();
                } else {

                    $restante = $trip->reserved_seat;

                    if ($restante < $attrs['seats'])
                        return response([
                            'status' => 'error',
                            'message ' => 'Le maximun de place dans le car est $restante.'
                        ], 403);

                    $new_place = new BookedPlace();
                    $new_place->nb_seat = $trip->reserved_seat;
                    $new_place->nb_remaining = $trip->reserved_seat - $attrs['seats'];
                    $new_place->date_of_journey = Carbon::parse($attrs['date_of_journey'])->format('Y-m-d');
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
                while (
                    $i < $attrs['seats']
                ) {

                    $passenger = new Passenger();
                    $passenger->reference =  $pnr_numberP . $i;
                    $passenger->user_id =  $user->id;
                    $passenger->first_name = $attrs['first_name'][$i];
                    $passenger->last_name = $attrs['last_name'][$i];
                    $passenger->date_of_journey = Carbon::parse($attrs['date_of_journey'])->format('Y-m-d');
                    $passenger->person_sos = $user->person_sos;
                    $passenger->mobile_person_sos = $user->mobile_person_sos;
                    $passenger->mobile = $attrs['mobile'][$i];
                    $passenger->trip_id = $trip->id;
                    $passenger->source_destination = ['' . $trip->startFrom->id . '', '' . $trip->endTo->id . ''];
                    $passenger->pickup_point = '' . $trip->startFrom->id . '';
                    $passenger->dropping_point = '' . $trip->endTo->id . '';
                    $passenger->compagnie_id = $trip->compagnie->id;
                    // $passenger->gender = $request->gender[$i];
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

                $array = explode(' ', $cp->_cpm_payment_date);
                $dateP = $array[0];
                $hourP = $array[1];

                $payment = new Payment();
                $payment->amount =  $cp->_cpm_amount;
                $payment->currency = $cp->_cpm_currency;
                $payment->status = $cp->_cpm_trans_status;
                $payment->payment_method = $cp->_payment_method;
                $payment->description = $cp->_cpm_designation;
                $payment->metadata = '';
                $payment->operator_id = $request->operator_id ?? "";
                $payment->reference = $cp->_cpm_trans_id;
                $payment->date_payment = $dateP;
                $payment->hour_payment = $hourP;
                $payment->payment_date = $cp->_cpm_payment_date;
                $payment->user_id = $user->id;
                $payment->compagnie_id = $trip->compagnie->id;
                $payment->save();

                //user point
                $bonus = bonusKKs();

                if ($bonus > 0) {
                    $user->point += intval($bonus * 0.25) * $attrs['seats'];
                    $user->total_point += intval($bonus * 0.25) * $attrs['seats'];
                    $user->save();

                    $notif = new UserNotification();
                    $notif->user_id = $user->id;
                    $notif->title = 'Bonus parrainage';
                    $notif->description = 'Vous avez obtenu(e) ' . intval($bonus * 0.25) * $attrs['seats'] . 'points pour l\'achat de billet. Car225 vous rémercie pour votre fidélité.';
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
                $compagnieNotification->user_id = $user->id;
                $compagnieNotification->title = $attrs['seats'] . " nouvelles reservations effectué.";
                $compagnieNotification->click_url = urlPath('compagnie.passenger.all');
                $compagnieNotification->save();

                $messageReturn = $attrs['seats'] > 1 ? 'Billets reservés avec succès.'  : 'Billet réservé avec succès';

                return response([
                    'status' => 'sucess',
                    'message ' =>  $messageReturn
                ], 200);
            }
        } catch (\Throwable $th) {

            return response([
                'message' => $th->getMessage(),
            ], 403);
        }
    }
}
