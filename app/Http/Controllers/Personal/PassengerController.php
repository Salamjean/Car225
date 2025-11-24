<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddPassagerRequest;
use App\Models\BookedPlace;
use App\Models\BookedTicket;
use App\Models\Compagnie;
use App\Models\CompagnieNotification;
use App\Models\Passenger;
use App\Models\TicketPrice;
use App\Models\Trip;
use App\Models\User;
use PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PassengerController extends Controller
{
    public function Today()
    {
        $pageTitle = 'Voyages aujourd\'hui';
        $pg = 'now';
        $emptyMessage = 'Pas de voyage aujourd\'hui';

        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        $places = BookedPlace::orderByDesc('created_at')->where('date_of_journey', date('Y-m-d'))->where('compagnie_id', $compagnie->id)
            ->with('trip',  function ($query){})
            ->paginate(getPaginate());

        return view('personal.passenger.list', compact('pageTitle', 'pg',  'places', 'emptyMessage'));
    }

    public function allTrip ()
    {
        $pageTitle = 'Listes des voyages reservés à venir';
        $pg = 'new';
        $emptyMessage = 'Pas de voyage';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        $places = BookedPlace::orderByDesc('created_at')->where('date_of_journey', '>', date('Y-m-d'))->where('compagnie_id', $compagnie->id)
            ->with('trip',  function ($query){})
            ->paginate(getPaginate());

        return view('personal.passenger.list', compact('pageTitle', 'pg',  'places', 'emptyMessage'));
    }

    public function historyTrip ()
    {
        $pageTitle = 'Historique des voyages effectués';
        $emptyMessage = 'Pas de voyage';
        $pg = 'history';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $places = BookedPlace::orderByDesc('created_at')->where('compagnie_id', $compagnie->id)
            ->with('trip')
            ->paginate(getPaginate());

        return view('personal.passenger.list', compact('pageTitle', 'pg', 'places', 'emptyMessage'));
    }

    public function viewTrip ($data)
    {
        $array = explode(' ', $data);
        $id = $array[1];
        $date = $array[0];

        $emptyMessage = 'Pas de passassers';
        $passengers = Passenger::where('trip_id',$id)->where('date_of_journey', $date)->get();
        $pageTitle = 'Passagers du ' . Carbon::parse($date)->format('d-m-Y') ;

        return view('personal.passenger.view_passengers', compact('passengers','array', 'pageTitle', 'emptyMessage'));
    }

    public function searchTripByTitle(Request $request)
    {
        $id = $request->_trip;
        $date = $request->_date;

        $array = [$date, $id];

        $emptyMessage = 'Pas de passassers';
        if ($request->champ == 'ref'){
            $passengers = Passenger::where('trip_id',$id)->where('reference','LIKE', "%$request->search%")->where('date_of_journey', $date)->get();
        }
        if ($request->champ == 'firstname'){
            $passengers = Passenger::where('trip_id',$id)->where('first_name','LIKE', "%$request->search%")->where('date_of_journey', $date)->get();
        }
        if ($request->champ == 'lastname'){
            $passengers = Passenger::where('trip_id',$id)->where('last_name','LIKE', "%$request->search%")->where('date_of_journey', $date)->get();
        }

        $pageTitle = 'Passagers du ' . Carbon::parse($date)->format('d-m-Y') ;

        return view('personal.passenger.view_passengers', compact('passengers','array', 'pageTitle', 'emptyMessage'));
    }

    public function pdfLoad($data)
    {
        $array = explode(' ', $data);
        $id = $array[1];
        $date = $array[0];

        $page = 'trip';

        $passengers = Passenger::where('trip_id',$id)->where('date_of_journey', $date)->get();

        $pdf = PDF::loadView('personal.passenger.pdf', compact('passengers', 'page'));

        return $pdf->stream();
    }

    public function addPassenger()
    {
        $pageTitle = 'Ajouter un passager'  ;
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $trips = Trip::active()
            ->where('compagnie_id',$compagnie->id)
            ->with(['schedule', 'startFrom', 'endTo', 'vehicle.price'])
            ->get();

        return view('personal.passenger.add_passenger', compact('trips', 'pageTitle'));
    }

    public function addSecondStepPassenger(AddPassagerRequest $request)
    {
        $request->validated();

        $attrs = $request->except('_token', 'trip');

        $date_of_journey = Carbon::parse($request->date_of_journey);
        $today = Carbon::today()->format('Y-m-d');
        if ($date_of_journey->format('Y-m-d') < $today) {
            $notify[] = ['error', 'La date du voyage ne peut pas être antérieure à aujourd\'hui.'];
            return redirect()->back()->withNotify($notify);
        }

        $dayOff =  $date_of_journey->format('w');

        $trip   = Trip::findOrFail($request->trip_id);
        $route              = $trip->route;
        $stoppages          = $trip->route->stoppages;
        $source_pos         = array_search($trip->startFrom->id, $stoppages);
        $destination_pos    = array_search($trip->endTo->id, $stoppages);

        //verification sur la date
        if (!empty($trip->day_off)) {
            if (in_array($dayOff, $trip->day_off)) {
                $notify[] = ['error', 'Pas de voyage disponible dans cette compagnie le ' . $date_of_journey->format('d-m-Y') . ' de ' . Carbon::parse($trip->schedule->start_from)->format('H:m') . ' à ' . Carbon::parse($trip->schedule->end_at)->format('H:m') . '.'];
                return redirect()->back()->withNotify($notify);
            }
        }

        //verification sur l'heure de voayge
        if ($date_of_journey->format('Y-m-d') == $today && Carbon::parse($trip->schedule->end_at)->format('H:i') <= Carbon::today()->format('H:i'))
        {
            $notify[] = ['error', 'Voyage déja en cours de préparation désolé!'];
            return redirect()->back()->withNotify($notify);
        }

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

        if (!$can_go) {
            $notify[] = ['error', 'Sélectionnez correctement le point de départ et le point d\'arriver'];
            return redirect()->back()->withNotify($notify);
        }

        //verification du prix du ticket
        $sdArray     = [''.$trip->startFrom->id. '', ''.$trip->endTo->id. ''];
        $ticketPrice = TicketPrice::where('vehicle_id', $trip->vehicle->id)->where('vehicle_route_id', $route->id)->first();
        $getPrice    = $ticketPrice->prices()

            ->where('source_destination', json_encode($sdArray))
            ->orWhere('source_destination', json_encode(array_reverse($sdArray)))
            ->first();

        if (!$getPrice) {
            $notify[] = ['error', 'Selection invalide'];
            return back()->withNotify($notify);
        }

        //reservation par jour
        $place = BookedPlace::where('date_of_journey', Carbon::parse($request->date_of_journey)->format('Y-m-d'))
            ->where('trip_id', $trip->id)
            ->where('hour_start_of_journey', Carbon::parse($trip->schedule->start_from)->format('H:i'))
            ->where('hour_end_of_journey', Carbon::parse($trip->schedule->end_at)->format('H:i'))
            ->first();

        if ($place) {

            $restante = $place->nb_remaining;

            if ($restante < $request->seats) {
                if ($restante == 0) {
                    $notify[] = ['error', 'Plus de place disponible pour la journée.'];
                    return back()->withNotify($notify);
                }
                $notify[] = ['error', 'Le nombre de place restante de la journée du ' . Carbon::parse($place->date_of_journey)->format('d-m-Y') . ' de ' . Carbon::parse($place->hour_start_of_journey)->format('H:i') . ' à ' . Carbon::parse($place->hour_end_of_journey)->format('H:i') . ' est : ' . $place->nb_remaining . '.'];
                return back()->withNotify($notify);
            }

        }
        else {

            $restante = $trip->reserved_seat;

            if ($restante < $request->seats)
            {
                $notify[] = ['error', "Le maximun de place dans le car est $restante."];
                return back()->withNotify($notify);
            }
        }

        $pageTitle = 'Formulaire de saisie' ;

        return view('personal.passenger.add_second_step_passenger', compact('trip', 'pageTitle','attrs'));
    }

    public function storePassenger(AddPassagerRequest $request)
    {

        $request->validated();

        $date_of_journey = Carbon::parse($request->date_of_journey);
        $today = Carbon::today()->format('Y-m-d');
        if ($date_of_journey->format('Y-m-d') < $today) {
            $notify[] = ['error', 'La date du voyage ne peut pas être antérieure à aujourd\'hui.'];
            return redirect()->back()->withNotify($notify);
        }

        $dayOff =  $date_of_journey->format('w');

        $trip = Trip::findOrFail($request->trip_id);
        $route = $trip->route;
        $stoppages = $trip->route->stoppages;
        $source_pos = array_search($trip->startFrom->id, $stoppages);
        $destination_pos = array_search($trip->endTo->id, $stoppages);

        //verification sur la date
        if (!empty($trip->day_off)) {
            if (in_array($dayOff, $trip->day_off)) {
                $notify[] = ['error', 'Pas de voyage disponible dans cette compagnie le ' . $date_of_journey->format('d-m-Y') . ' de ' . Carbon::parse($trip->schedule->start_from)->format('H:m') . ' à ' . Carbon::parse($trip->schedule->end_at)->format('H:m') . '.'];
                return redirect()->back()->withNotify($notify);
            }
        }

        //verification sur l'heure de voayge
        if ($date_of_journey->format('Y-m-d') == $today && Carbon::parse($trip->schedule->end_at)->format('H:i') <= Carbon::today()->format('H:i'))
        {
            $notify[] = ['error', 'Voyage déja en cours de préparation désolé!'];
            return redirect()->back()->withNotify($notify);
        }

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

        if (!$can_go) {
            $notify[] = ['error', 'Sélectionnez correctement le point de départ et le point d\'arriver'];
            return redirect()->back()->withNotify($notify);
        }

        //verification du prix du ticket
        $sdArray     = [''.$trip->startFrom->id. '', ''.$trip->endTo->id. ''];
        $ticketPrice = TicketPrice::where('vehicle_id', $trip->vehicle->id)->where('vehicle_route_id', $route->id)->first();
        $getPrice    = $ticketPrice->prices()

            ->where('source_destination', json_encode($sdArray))
            ->orWhere('source_destination', json_encode(array_reverse($sdArray)))
            ->first();

        if (!$getPrice) {
            $notify[] = ['error', 'Selection invalide'];
            return back()->withNotify($notify);
        }

        //reservation par jour
        $place = BookedPlace::where('date_of_journey', Carbon::parse($request->date_of_journey)->format('Y-m-d'))
            ->where('trip_id', $trip->id)
            ->where('hour_start_of_journey', Carbon::parse($trip->schedule->start_from)->format('H:i'))
            ->where('hour_end_of_journey', Carbon::parse($trip->schedule->end_at)->format('H:i'))
            ->first();

        if ($place) {

            $restante = $place->nb_remaining;

            if ($restante < $request->seats) {
                if ($restante == 0) {
                    $notify[] = ['error', 'Plus de place disponible pour la journée.'];
                    return back()->withNotify($notify);
                }
                $notify[] = ['error', 'Le nombre de place restante de la journée du ' . Carbon::parse($place->date_of_journey)->format('d-m-Y') . ' de ' . Carbon::parse($place->hour_start_of_journey)->format('H:i') . ' à ' . Carbon::parse($place->hour_end_of_journey)->format('H:i') . ' est : ' . $place->nb_remaining . '.'];
                return back()->withNotify($notify);
            }

            $place->nb_remaining = $place->nb_remaining - $request->seats;
            $place->save();

        }
        else {

            $restante = $trip->reserved_seat;

            if ($restante < $request->seats)
            {
                $notify[] = ['error', "Le maximun de place dans le car est $restante."];
                return back()->withNotify($notify);
            }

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
        while ($i < $request->seats)
         {

            $data = $request->validate([
                "first_name$i" => 'required|min:3',
                "last_name$i" => 'required|min:3',
                "mobile$i" => 'required|min:10|max:10',
                "gender$i" => 'required|integer'
            ], [
                "first_name$i.required"  => "Renseignez le nom du passager n°" . $i+1 . "svp.",
                "last_name$i.required"  => "Renseignez le prénoms du passager n°" . $i+1 . "svp.",
                "mobile$i.mobile"  => "Renseignez le numéro du passager n°" . $i+1 . "svp.",
                "gender$i.required"  => "Renseignez le genre du passager n°" . $i+1 . "svp.",
                "first_name$i.min"  => "Le nom des passagers doivent contenir au moins trois caractères",
                "last_name$i.min"  => "Le prénoms des passagers doivent contenir au moins trois caractères",
                "mobile$i.min"  => "Le numéro de téléphone doit contenir 10 chiffres",
                "mobile$i.max"  => "Le numéro de téléphone doit contenir 10 chiffres",
            ]);


            $passenger = new Passenger();
            $passenger -> reference =  $pnr_numberP . $i;
            $passenger -> first_name = $data["first_name$i"];
            $passenger -> last_name = $data["last_name$i"];
            $passenger -> date_of_journey = Carbon::parse($request->date_of_journey)->format('Y-m-d');
            $passenger -> person_sos = $request->person_sos;
            $passenger -> mobile_person_sos = $request->mobile_person_sos;
            $passenger -> mobile = $data["mobile$i"];;
            $passenger -> trip_id = $trip->id;
            $passenger -> source_destination = ['' . $trip->startFrom->id . '', '' . $trip->endTo->id . ''];
            $passenger -> pickup_point = '' . $trip->startFrom->id . '';
            $passenger -> dropping_point = '' . $trip->endTo->id . '';
            $passenger -> compagnie_id = $trip->compagnie->id;
            $passenger -> personal_id = Auth::guard('personal')->user()->id;
            $passenger -> gender = $data["gender$i"];
            $passenger -> ticket_count = 1;
            $passenger -> unit_price = $getPrice->price;
            $passenger -> sub_total = $getPrice->price;
            $passenger -> status = 2;
            $passenger -> save();

            $ticket = new BookedTicket();
            $ticket -> reference = $pnr_numberT . $i;
            $ticket -> passenger_id = $passenger->id;
            $ticket -> save();

            $i++;
        }

        $notify[] = ['success', 'Passager enregistré avec succès'];
        return redirect('personal/dashboard')->withNotify($notify);
    }

    public function viewPassenger($id)
    {
        $passenger = Passenger::findOrFail($id);
        $pageTitle = "Passager - $passenger->first_name $passenger->last_name";
        $emptyMessage = 'Pas de voyage';

        $method_payment =  'Source du paiement inconnue';

        if ($passenger->status == 1)
        {
            $method_payment =   'Payer en ligne';
        }
        if ($passenger->status == 2)
        {
            $method_payment =   'Payer en espece';
        }

        $qrP = QrCode::size(200)
            ->style('dot')
            ->eye('circle')
            ->color(0, 0, 255)
            ->margin(1)
            ->generate(
                $passenger->bookedTicket->reference . "::" . $passenger->reference . "::" . $passenger->first_name . "::" . $passenger->last_name . "::" . $method_payment . "::" . $passenger->trip->startFrom->name . "::" . $passenger->trip->endTo->name . "::" . $passenger->ticket_count . "::" . $passenger->unit_price . "::" . $passenger->sub_total . "::" . showDateTime($passenger->date_of_journey, 'd-m-Y') . "::" . showDateTime($passenger->trip->schedule->end_at, 'H:i') ,
            );

        return view('personal.passenger.view_passenger', compact('passenger', 'qrP', 'pageTitle', 'emptyMessage'));
    }

    public function pdfLoadPassager($id)
    {

        $page = 'passenger';
        $passenger = Passenger::findOrFail($id);

        $qrP = base64_encode(QrCode::size(200)
            ->style('dot')
            ->eye('circle')
            ->color(0, 0, 255)
            ->margin(1)
            ->generate(
                "$passenger->reference - $passenger->first_name $passenger->last_name \n $passenger->mobile",
            ));

        $qrT = base64_encode(QrCode::size(200)
            ->margin(1)
            ->generate(
                $passenger->bookedTicket[0]->reference . "::" . $passenger->bookedTicket[0]->status . "::" . $passenger->trip->startFrom->name . "::" . $passenger->trip->endTo->name . "::" . $passenger->bookedTicket[0]->ticket_count . "::" . $passenger->bookedTicket[0]->unit_price . "::" . $passenger->bookedTicket[0]->sub_total . "::" . showDateTime($passenger->date_of_journey, 'd-m-Y') . "::" . showDateTime($passenger->trip->schedule->end_at, 'H:i') ,
            ));

        $pdf = PDF::loadView('personal.passenger.pdf', compact('passenger', 'page', 'qrP', 'qrT'));

        return $pdf->stream();
    }



}
