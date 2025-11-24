<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\City;
use App\Models\Trip;
use App\Models\User;
use App\Models\Payment;
use App\Models\EmailLog;
use Barryvdh\DomPDF\PDF;
use App\Models\Compagnie;
use App\Models\Passenger;
use App\Models\BookedPlace;
use App\Models\TicketPrice;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Models\BookedTicket;
use Illuminate\Http\Request;
use App\Models\CompagnieBank;
use App\Rules\FileTypeValidate;
use App\Mail\CompagnieLoginEmail;
use App\Models\AdminNotification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\CompagnieNotification;
use App\Http\Requests\AddPassagerRequest;
use App\Mail\CompagnieResetPasswordEmail;
use Illuminate\Support\Facades\Hash;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ManageCompagniesController extends Controller
{

    public function allCompanies()
    {

        $pageTitle = 'Gestion des Compagnies';
        $emptyMessage = 'No data found! ';
        $companies = Compagnie::with('city')->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.companies.list', compact('pageTitle', 'emptyMessage', 'companies'));

    }
    public function create()
    {
        $pageTitle = 'Gestion des Compagnies';
        $emptyMessage = 'No data found! ';
        $cities = City::all();

        return view('admin.companies.create', compact('pageTitle', 'emptyMessage', 'cities'));
    }

    public function register(Request $request)
    {

        // Valider les données de la requête
        $request->validate([
            'name' => 'required',
            'city' => 'required',
            'slogan' => 'nullable',
            'single' => 'required',
            'logo' => ['nullable','image',new FileTypeValidate(['jpg','jpeg','png'])],
            'image' => ['nullable','image',new FileTypeValidate(['jpg','jpeg','png'])],
            'username' => 'required|unique:compagnies,username',
            'email' => 'required|email|unique:compagnies,email',
            'balance' => 'nullable|numeric',
            'mobile' => 'required',
            'description' => 'nullable',
            'address' => 'required',
        ]);

        $companies = new Compagnie();

        if ($request->hasFile('image')) {
            try {
                $old = $companies->image ?: null;
                $companies->image = uploadImage($request->image, imagePath()['cover']['compagnie']['path'], imagePath()['cover']['compagnie']['size'], $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Image could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }
        if ($request->hasFile('logo')) {
            try {
                $old = $companies->logo ?: null;
                $companies->logo = uploadImage($request->logo, imagePath()['logo']['compagnie']['path'], imagePath()['logo']['compagnie']['size'], $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'logo could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }
        // Générer un nouveau mot de passe aléatoire
        $password = Str::random(8);
        $pwd = $password;

        $companies->name = $request->name;
        $companies->slogan = $request->slogan;
        $companies->city_id = $request->city;
        $companies->single = $request->single;
        $companies->email = $request->email;
        $companies->username = $request->username;
        $companies->country_code = '225';
        $companies->mobile = $request->mobile;
        $companies->description = $request->description;
        $companies->address = $request->address;
        $companies->password = Hash::make($password);
        $companies->status = 1;
        $companies->password_reset_status = 0;
        $companies->save();

        // envoi d'un email de confirmation
        Mail::to($companies->email)->send(new CompagnieLoginEmail($companies, $pwd));

        //envoi SMS
        $notify[] = ['success', 'La compagnie a été crée avec succès.'];
        return redirect()->route('admin.companies.all')->withNotify($notify);

    }

    public function activeCompanies()
    {
        $pageTitle = 'Compagnies Actives';
        $emptyMessage = 'Aucun donnée trouvé! ';
        $companies = Compagnie::active()->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.companies.list', compact('pageTitle', 'emptyMessage', 'companies'));
    }

    public function bannedCompanies()
    {
        $pageTitle = 'Compagnies suspendues';
        $emptyMessage = 'Aucun donnée trouvé! ';
        $companies = Compagnie::banned()->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.companies.list', compact('pageTitle', 'emptyMessage', 'companies'));
    }

    public function emailUnverifiedCompanies()
    {
        $pageTitle = 'Email Unverified Companies';
        $emptyMessage = 'No email unverified Compagnie found';
        $companies = Compagnie::emailUnverified()->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.companies.list', compact('pageTitle', 'emptyMessage', 'companies'));
    }
    public function emailVerifiedCompanies()
    {
        $pageTitle = 'Email Verified Companies';
        $emptyMessage = 'No email verified comapny found';
        $companies = Compagnie::emailVerified()->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.companies.list', compact('pageTitle', 'emptyMessage', 'companies'));
    }

    public function smsUnverifiedComapnies()
    {
        $pageTitle = 'SMS Unverified Companies';
        $emptyMessage = 'No sms unverified Compagnie found';
        $companies = Compagnie::smsUnverified()->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.companies.list', compact('pageTitle', 'emptyMessage', 'companies'));
    }


    public function smsVerifiedCompanies()
    {
        $pageTitle = 'SMS Verified Companies';
        $emptyMessage = 'No sms verified Compagnie found';
        $companies = Compagnie::smsVerified()->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.companies.list', compact('pageTitle', 'emptyMessage', 'companies'));
    }


    public function search(Request $request, $scope)
    {
        $search = $request->search;
        $companies = Compagnie::where(function ($compagnie) use ($search) {
            $compagnie->where('username', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%");
        });
        $pageTitle = '';
        if ($scope == 'active') {
            $pageTitle = 'Active ';
            $companies = $companies->where('status', 1);
        }elseif($scope == 'banned'){
            $pageTitle = 'Banned';
            $companies = $companies->where('status', 0);
        }elseif($scope == 'emailUnverified'){
            $pageTitle = 'Email Unverified ';
            $companies = $companies->where('ev', 0);
        }elseif($scope == 'smsUnverified'){
            $pageTitle = 'SMS Unverified ';
            $companies = $companies->where('sv', 0);
        }elseif($scope == 'withBalance'){
            $pageTitle = 'With Balance ';
            $companies = $companies->where('balance','!=',0);
        }

        $companies = $companies->paginate(getPaginate());
        $pageTitle .= 'Recherche compagnie - ' . $search;
        $emptyMessage = 'Pas de resultat trouvé';
        return view('admin.companies.list', compact('pageTitle', 'search', 'scope', 'emptyMessage', 'companies'));
    }
    public function edit($id) {
        $pageTitle = 'Edit compagnie';
        $company = Compagnie::findOrFail($id);
        $cities = City::get();
        return view('admin.companies.edit', compact('pageTitle','company','cities'));
    }

    public function detail($id)
    {
        $pageTitle = 'Detail compagnie';
        $company = Compagnie::findOrFail($id);
        $cities = City::get();
        $widget['trips_today_count'] = BookedPlace::where('date_of_journey', date('Y-m-d'))->where('compagnie_id', $id)->count();
        $widget['trips_history_count'] = BookedPlace::where('compagnie_id', $id)->count();
        $widget['trips_new_count'] = BookedPlace::where('date_of_journey', '>=', date('Y-m-d'))->where('compagnie_id', $id)->count();
        $widget['balance'] = $company->balance;
        $widget['payment_today'] = Payment::where('date_payment', date('Y-m-d'))->count();
        $widget['payment_list'] = Payment::orderByDesc('created_at')->where('compagnie_id', $id)->count();
        $widget['new_notifications'] = CompagnieNotification::where('read_status', 0)->count();

        $emptyMessagePlaces = 'Pas de tickets reservé';
        $places = Passenger::where('compagnie_id', $id)
            ->orderByDESC('created_at')
            ->with('trip')
            ->take(8)
            ->get();

        // Revenue Graph
            //test avec status == 0 : rejected
        $revenue = Passenger::where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))->where('status', 0)
            ->where('compagnie_id', $id)
            ->selectRaw('sum(sub_total) as totalPrice')
            ->selectRaw('DATE(created_at) day')
            ->groupBy('day')->get();

        $revenues['jour'] = collect([]);
        $revenues['somme'] = collect([]);
        $revenue->map(function ($item) use ($revenues) {
            $revenues['jour']->push(date('d M', strtotime($item->day)));
            $revenues['somme']->push($item->totalPrice + 0);
        });

        return view('admin.companies.detail', compact('pageTitle','revenues','widget','places', "emptyMessagePlaces",'company','cities'));
    }

    public function update(Request $request, $id)
    {
        $compagnie = Compagnie::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'slogan' => 'nullable',
            'ev' => 'nullable',
            'sv' => 'nullable',
            'status' => 'nullable',
            'single' => 'required',
            'logo' => ['nullable','image',new FileTypeValidate(['jpg','jpeg','png'])],
            'email' => 'required|email|max:90',
            'mobile' => 'required',
            'balance' => 'nullable|numeric',
            'image' => ['nullable','image',new FileTypeValidate(['jpg','jpeg','png'])],
            'description' => 'nullable',
            'address' => 'required',
            'city' => 'required',
        ]);

        if ($request->hasFile('image')) {
            try {
                $old = $compagnie->image ?: null;
                $compagnie->image = uploadImage($request->image, imagePath()['cover']['compagnie']['path'], imagePath()['cover']['compagnie']['size'], $old);
            } catch (Exception $exp) {
                $notify[] = ['error', 'Image could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }
        if ($request->hasFile('logo')) {
            try {
                $old = $compagnie->logo ?: null;
                $compagnie->logo = uploadImage($request->logo, imagePath()['logo']['compagnie']['path'], imagePath()['logo']['compagnie']['size'], $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Logo could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }

        $compagnie->mobile = $request->mobile;
        $compagnie->name = $request->name;
        $compagnie->single = $request->single;
        $compagnie->slogan = $request->slogan;
        $compagnie->email = $request->email;
        $compagnie->address =  $request->address;
        $compagnie->city_id = $request->city;
        $compagnie->status = $request->status ? 1 : 0;
        $compagnie->ev = $request->ev ? 1 : 0;
        $compagnie->sv = $request->sv ? 1 : 0;
        $compagnie->save();

        $notify[] = ['success', 'Données de compagnie modfiée avec succès.'];
        return redirect()->back()->withNotify($notify);
    }

    public function CompagnieLoginHistory($id)
    {
        $compagnie = Compagnie::findOrFail($id);
        $pageTitle = 'Historique de connexion compagnie - ' . $compagnie->username;
        $emptyMessage = 'Pas encore connecté.';
        $login_logs = $compagnie->login_logs()->orderBy('id','desc')->with('Compagnie')->paginate(getPaginate());
        return view('admin.companies.logins', compact('pageTitle', 'emptyMessage', 'login_logs'));
    }

    public function showEmailSingleForm($id)
    {
        $compagnie = Compagnie::findOrFail($id);
        $pageTitle = 'Send Email To: ' . $compagnie->username;
        return view('admin.companies.email_single', compact('pageTitle', 'compagnie'));
    }

    public function sendEmailSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);


        $compagnie = Compagnie::findOrFail($id);
        sendGeneralEmail($compagnie->email, $request->subject, $request->message, $compagnie->username);
        $notify[] = ['success', $compagnie->username . ' will receive an email shortly.'];
        return back()->withNotify($notify);
    }

    public function showEmailAllForm()
    {
        $pageTitle = 'Envoyez un mail aux compagnies';
        return view('admin.companies.email_all', compact('pageTitle'));
    }

    public function sendEmailAll(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);


        foreach (Compagnie::where('status', 1)->get() as $compagnie) {
            sendGeneralEmail($compagnie->email, $request->subject, $request->message, $compagnie->username);
        }

        $notify[] = ['success', 'Email envoyé a tout vos compagnies.'];
        return back()->withNotify($notify);
    }

    public function login($id)
    {
        $compagnie = Compagnie::findOrFail($id);
        Auth::login($compagnie);
        return redirect()->route('compagnie.dashboard');
    }

    public function emailLog($id){
        $compagnie = Compagnie::findOrFail($id);
        $pageTitle = 'Email log of '.$compagnie->username;
        $logs = EmailLog::where('Compagnie_id',$id)->with('Compagnie')->orderBy('id','desc')->paginate(getPaginate());
        $emptyMessage = 'No data found';
        return view('admin.companies.email_log', compact('pageTitle','logs','emptyMessage','compagnie'));
    }

    public function emailDetails($id){
        $email = EmailLog::findOrFail($id);
        $pageTitle = 'Email details';
        return view('admin.companies.email_details', compact('pageTitle','email'));
    }

    public function resetDefaultPassword(Request $request){
        $request->validate(['id' => 'required|integer']);

        $compagnie = Compagnie::findOrFail($request->id);

        // Générer un nouveau mot de passe aléatoire
        $newPassword = Str::random(10);
        // Définir la date et l'heure d'expiration du token
        $expires = now()->addMinutes(2);

        $compagnie ->update([
            // Enregistrer le nouveau mot de passe haché
            'password' => Hash::make($newPassword),
            'password_reset_status' => 1,
            'created_at' => now(),
            'expires_at' => $expires
        ]);
        // envoi d'un email de confirmation
        Mail::to($compagnie->email)->send(new CompagnieResetPasswordEmail($compagnie, $newPassword));

        if($compagnie->password_reset_status == 1){
            $notify[] = ['success', 'Mot de passe réinitialisé avec succès'];
        }else{
            $notify[] = ['success', 'Mot de passe réinitialisé avec succès'];
        }
        return back()->withNotify($notify);
    }


    /**** Compagnie dashboard info */

    public function Today($id)
    {
        $pg = 'now';
        $emptyMessage = 'Pas de voyage aujourd\'hui';
        $compagnie = Compagnie::findOrFail($id);
        $pageTitle = "$compagnie->name :: Voyages aujourd'hui";
        $places = BookedPlace::orderByDesc('created_at')->where('date_of_journey', date('Y-m-d'))->where('compagnie_id', $id)
            ->with('trip',  function ($query){})
            ->paginate(getPaginate());
        return view('admin.companies.passenger.list', compact('pageTitle', 'pg',  'places', 'emptyMessage','compagnie'));
    }

    public function allTrip ($id)
    {
        $pg = 'new';
        $emptyMessage = 'Pas de voyage';
        $compagnie = Compagnie::findOrFail($id);
        $pageTitle = "$compagnie->name :: Listes des voyages reservés à venir";
        $places = BookedPlace::orderByDesc('created_at')->where('date_of_journey', '>', date('Y-m-d'))->where('compagnie_id', $id)
            ->with('trip',  function ($query){})
            ->paginate(getPaginate());

        return view('admin.companies.passenger.list', compact('pageTitle', 'pg',  'places', 'emptyMessage','compagnie'));
    }

    public function historyTrip ($id)
    {
        $emptyMessage = 'Pas de voyage';
        $pg = 'history';
        $compagnie = Compagnie::findOrFail($id);
        $pageTitle = "$compagnie->name :: Historique des voyages effectués";
        $places = BookedPlace::orderByDesc('created_at')->where('compagnie_id', $id)
            ->with('trip',  function ($query){})
            ->paginate(getPaginate());

        return view('admin.companies.passenger.list', compact('pageTitle', 'pg', 'places', 'emptyMessage','compagnie'));
    }

    public function viewTrip ($data)
    {
        $array = explode(' ', $data);
        $id = $array[1];
        $date = $array[0];

        $emptyMessage = 'Pas de passassers';
        $passengers = Passenger::where('trip_id',$id)->where('date_of_journey', $date)->get();
        $pageTitle = 'Passagers du ' . Carbon::parse($date)->format('d-m-Y') ;

        return view('admin.companies.passenger.view_passengers', compact('passengers','array', 'pageTitle', 'emptyMessage'));
    }

    public function pdfLoad($data)
    {
        $array = explode(' ', $data);
        $id = $array[1];
        $date = $array[0];

        $page = 'trip';

        $passengers = Passenger::where('trip_id',$id)->where('date_of_journey', $date)->get();

        $pdf = PDF::loadView('companies.passenger.pdf', compact('passengers', 'page'));

        return $pdf->stream();
    }

    public function addPassenger()
    {
        $pageTitle = 'Ajouter un passager'  ;
        $trips = Trip::active()
            ->where('compagnie_id', Auth::guard('compagnie')->user()->id)
            ->with(['schedule', 'startFrom', 'endTo', 'fleetType.price'])
            ->get();

        return view('compagnie.passenger.add_passenger', compact('trips', 'pageTitle'));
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
        $ticketPrice = TicketPrice::where('fleet_type_id', $trip->fleetType->id)->where('vehicle_route_id', $route->id)->first();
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
        $pnr_number = 'P-' . $trip->compagnie->single . getTrx(6);
        $passenger = new Passenger();
        $passenger -> reference =  $pnr_number;
        $passenger -> first_name = $request->first_name;
        $passenger -> last_name = $request->last_name;
        $passenger -> date_of_journey = Carbon::parse($request->date_of_journey)->format('Y-m-d');
        $passenger -> person_sos = $request->person_sos;
        $passenger -> mobile_person_sos = $request->mobile_person_sos;
        $passenger -> mobile = $request->mobile;
        $passenger -> trip_id = $trip->id;
        $passenger -> source_destination = ['' . $trip->startFrom->id . '', '' . $trip->endTo->id . ''];
        $passenger -> pickup_point = '' . $trip->startFrom->id . '';
        $passenger -> dropping_point = '' . $trip->endTo->id . '';
        $passenger -> compagnie_id = $trip->compagnie->id;
        $passenger -> gender = $request->gender;
        $passenger -> ticket_count = $request->seats;
        $passenger -> unit_price = $getPrice->price;
        $passenger -> sub_total = $request->seats * $getPrice->price;
        $passenger -> status = 2;
        $passenger -> save();

        $pnr_number = 'T-' . $trip->compagnie->single . getTrx(6);
        $ticket = new BookedTicket();
        $ticket -> reference = $pnr_number;
        $ticket -> passenger_id = $passenger->id;
        $ticket -> save();

        $notify[] = ['success', 'Passager enregistré avec succès'];
        return redirect()->back()->withNotify($notify);
    }

    public function viewPassenger($id)
    {
        $passenger = Passenger::findOrFail($id);
        $pageTitle = "Passager - $passenger->first_name $passenger->last_name";
        $emptyMessage = 'Pas de voyage';

        $qrP = QrCode::size(200)
            ->style('dot')
            ->eye('circle')
            ->color(0, 0, 255)
            ->margin(1)
            ->generate(
                $passenger->reference . "::" . $passenger->status . "::" . $passenger->trip->startFrom->name . "::" . $passenger->trip->endTo->name . "::" . $passenger->ticket_count . "::" . $passenger->unit_price . "::" . $passenger->sub_total . "::" . showDateTime($passenger->date_of_journey, 'd-m-Y') . "::" . showDateTime($passenger->trip->schedule->end_at, 'H:i') ,
            );

        return view('admin.companies.passenger.detail_passenger', compact('passenger', 'qrP', 'pageTitle', 'emptyMessage'));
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

        $pdf = PDF::loadView('admin.companies.passenger.pdf', compact('passenger', 'page', 'qrP', 'qrT'));

        return $pdf->stream();
    }


    /****** Compagnie paiement info */

    public function pay($id)
    {
        $pageTitle = 'Mon compte';
        $pg = 'now';
        $emptyMessage = "Transaction vide";
        $compagnie = Compagnie::findOrFail($id);
        //dd($compagnie->transactions());
        $compagnie = Compagnie::where('id', $id)->with('transactions')->first();
        $bank = CompagnieBank::where('compagnie_id', $id)->first();
        return view('admin.companies.payment.pay', compact('pageTitle', 'pg',  'compagnie', 'emptyMessage', 'bank'));
    }

    public function list($id)
    {
        $pageTitle = 'Liste des paiements';
        $pg = 'all';
        $emptyMessage = "Pas de paiements trouvés";
        $compagnie = Compagnie::findOrFail($id);
        $payments = Payment::orderByDesc('created_at')
            ->where('compagnie_id', $id)
            ->with('compagnie')
            ->with('user')
            ->paginate(getPaginate());
        $sum = Payment::where('compagnie_id', $id)->sum('amount');

        return view('admin.companies.payment.list', compact('pageTitle', 'pg',  'payments', 'emptyMessage', 'sum','compagnie'));
    }

    public function paiementToday($id)
    {
        $pageTitle = "Paiements effectués aujourd'hui";
        $pg = 'now';
        $emptyMessage = "Liste vide";
        $compagnie = Compagnie::findOrFail($id);
        $payments = Payment::orderByDesc('created_at')
            ->where('date_payment', date('Y-m-d'))
            ->where('compagnie_id', $id)
            ->with('compagnie')
            ->with('user')
            ->paginate(getPaginate());

        $sum = Payment::where('compagnie_id', $id)->where('date_payment', date('Y-m-d'))->sum('amount');

        return view('admin.companies.payment.list', compact('pageTitle', 'pg', 'emptyMessage', 'sum', 'payments', 'compagnie'));
    }
    public function storePayment(Request $request, $id)
    {

        /*
         * Code :
         *      -1 : Somme sur CinetPay insuffisante
         *      -2 : Echec lors de la transaction vers CinetPay
         *      -3 : Pas de methode de paiement trouvé
         */
        $compagnie = Compagnie::findOrFail($id);

        //verfication de connexion
        if (!$compagnie) {
            $notify[] = ['error', 'Connectez vous s\'il vous plait'];
            return redirect()->intended(route('compagnie.login'))->withNotify($notify);
        }

        $request->validate([
            "methodd" => "required|string",
            "amount" => "required|integer",
        ]);

        if ($compagnie->balance != $request->amount)
        {
            $notify[] = ['error', 'Erreur de transaction.'];
            return redirect()->route('compagnie.dashboard')->withNotify($notify);
        }

        if ($request->methodd != 'bank' && $request->methodd != 'mobile_money')
        {
            $notify[] = ['error', 'Erreur de transaction.'];
            return redirect()->route('compagnie.dashboard')->withNotify($notify);
        }

        if ($request->methodd == 'mobile_money')
        {
            //login cinetPay
            $loginCinetPay = $this->loginCinetPay();
            $token = $loginCinetPay['data']['token'];

            //verify amount account cinetPay
            $amountCinetPay = $this->amountCinetPay($token);
            $amount = $amountCinetPay['data']['countryBalance']['CI']['available'];

            if ($amount < $compagnie->balance)
            {
                $notify[] = ['error', 'Erreur de transaction. Code : -1'];
                return redirect()->route('compagnie.dashboard')->withNotify($notify);
            }

            //verify status payment mobile
            if ($compagnie->payment_status != 1)
            {
                $notify[] = ['error', 'Numéro de téléphone non prise en compte.'];
                return redirect()->route('compagnie.dashboard')->withNotify($notify);
            }

            //transfert
            if ($compagnie->payment_method == 'WAVECI')
            {
                $transfertCinetPay = $this->transferPaymentCinetPay($token, $compagnie->payment_mobile, $compagnie->balance, urlPath('compagnie.payment.pay'), $compagnie->id );
            }else{
                $transfertCinetPay = $this->transferPaymentCinetPay($token, $compagnie->payment_mobile, $compagnie->balance, urlPath('compagnie.payment.pay'), $compagnie->id, $compagnie->payment_method );
            }

            //verify success transaction
            if ($transfertCinetPay['message'] != 'OPERATION_SUCCES')
            {
                $notify[] = ['error', 'Erreur de transaction. Code : -2'];
                return redirect()->route('compagnie.dashboard')->withNotify($notify);
            }

            $dataResponse = $transfertCinetPay['data'];

            //create transaction
            $transaction = new Transaction();
            $transaction->transaction_id = $dataResponse['transaction_id'];
            $transaction->amount = $dataResponse['amount'];
            $transaction->client_transaction_id = $dataResponse['client_transaction_id'];
            $transaction->notify_url = $dataResponse['notify_url'];
            $transaction->payment_method = $dataResponse['payment_method'] ?? null;
            $transaction->status = $dataResponse['status'];
            $transaction->status_admin = 1;
            $transaction->treatment_status = $dataResponse['treatment_status'];
            $transaction->lot = $dataResponse['lot'] ?? null;
            $transaction->save();

            //withdraw the sum
            $compagnie->balance = 0;
            $compagnie->save();

            //notify admin
            $adminNotification = new AdminNotification();
            $adminNotification->compagnie_id = $compagnie->id;
            $adminNotification->title = "Un retrait d'argent venant de la compagnie $compagnie->name vient d'être effectué. Montant : $request->balance XOF";
            $adminNotification->save();

            $notify[] = ['success', 'Transaction effectuée avec succès.'];
            return redirect()->back()->withNotify($notify);
        }

        if ($request->methodd == 'bank')
        {

            $bank = CompagnieBank::where('compagnie_id', $compagnie->id)->first();

            //verify status payment mobile
            if ($bank->status != 1)
            {
                $notify[] = ['error', 'Compte non pris en charge.'];
                return redirect()->route('compagnie.dashboard')->withNotify($notify);
            }


        }

        $notify[] = ['error', 'Erreur de transaction. Code : -3'];
        return redirect()->back()->withNotify($notify);

    }

    public function historyUser ($id)
    {
        $pageTitle = "Paiements effectués";
        $emptyMessage = "Liste vide";
        $payments = Payment::orderByDesc('created_at')
            ->where('user_id', $id)
            ->where('compagnie_id', Auth::guard('compagnie')->user()->id)
            ->with('compagnie')
            ->with('user')
            ->paginate(getPaginate());

        $sum = Payment::where('compagnie_id', Auth::guard('compagnie')->user()->id)->where('date_payment', date('Y-m-d'))->sum('amount');

        return view('admin.companies.payment.view_user_payment', compact('pageTitle',  'payments', 'emptyMessage', 'sum'));
    }

    public function searchPayment(Request $request)
    {

        $pageTitle = "Recherche sur $request->search";
        $emptyMessage = "Liste vide";
        $pg = $request->pg;

        if ($pg == 'all')
        {
            $payments = Payment::orderByDesc('created_at')
                ->where('compagnie_id', Auth::guard('compagnie')->user()->id)
                ->where('date_payment', $request->search)
                ->with('compagnie')
                ->with('user')
                ->paginate(getPaginate());
            $sum = Payment::where('compagnie_id', Auth::guard('compagnie')->user()->id)->sum('amount');

        }

        return view('admin.companies.payment.list', compact('pageTitle', 'pg',  'payments', 'emptyMessage', 'sum'));
    }


    /*
     * RIB CONFIRM***************>
     */

    public function ribConfirm($id)
    {
        $pageTitle = 'Confirmation du RIB';

        $bank = CompagnieBank::findOrFail($id);

        $company = Compagnie::findOrFail($bank->compagnie_id);

        return view('admin.companies.rib_confirm', compact('pageTitle',  'company', 'bank'));
    }

    public function  ribSubmit($data)
    {

        $array = explode(' ', $data);
        $response = $array[0];
        $id = $array[1];

        $bank = CompagnieBank::findOrFail($id);

        $response == "yes" ?  $bank->status = 1 : $bank->status = 3;

        $bank->save();

        $compagnieNotification = new CompagnieNotification();
        $compagnieNotification->compagnie_id = $bank->compagnie_id;
        $compagnieNotification->compagnie_bank_id = $bank->id;

        if ($response == "yes") { $compagnieNotification->title = "RIB confirmé par l'administrateur du site."; }
        else { $compagnieNotification->title = "RIB rejété par l'administrateur du site."; }

        $compagnieNotification->click_url = urlPath('compagnie.profile');
        $compagnieNotification->save();

        $notify[] = ['success', 'Status RIB modifié avec succès.'];
        return redirect()->route('admin.companies.all')->withNotify($notify);

    }

    public function transactionConfirm($id)
    {

        $pageTitle = 'Confirmation de virement';

        $transaction = Transaction::findOrFail($id);

        $company = Compagnie::findOrFail($transaction->compagnie_id);

        $bank = CompagnieBank::where('compagnie_id', $transaction->compagnie_id)->first();

        return view('admin.companies.transaction_confirm', compact('pageTitle',  'company', 'bank','transaction'));

    }

    public function transactionSubmit(Request $request, $id)
    {

        $request->validate([
            "reference" => "required|string",
            "date_retrait" => "required|date",
        ]);

        $transaction = Transaction::findOrFail($id);

        $transaction -> reference = $request->reference;
        $transaction -> date_retrait = $request->date_retrait;
        $transaction -> status_admin = 1;
        $transaction -> status = 'success';
        $transaction -> save();

        $notify[] = ['success', 'Status RIB modifié avec succès.'];
        return redirect()->route('admin.companies.all')->withNotify($notify);

    }

}
