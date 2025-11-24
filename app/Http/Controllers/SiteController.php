<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Page;
use App\Models\Trip;
use App\Models\User;
use App\Models\Counter;
use App\Models\Payment;
use App\Models\Vehicle;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\Schedule;
use App\Models\Compagnie;
use App\Models\Companion;
use App\Models\Passenger;
use App\Models\Promotion;
use App\Models\RouteList;
use App\Models\BookedPlace;
use App\Models\TicketPrice;
use App\Models\BookedTicket;
use App\Models\VehicleRoute;
use Illuminate\Http\Request;
use App\Models\MethodPayment;
use App\Models\PromotionItem;
use App\Models\SupportTicket;
use App\Models\SupportMessage;
use App\Models\UserNotification;
use App\Models\AdminNotification;
use App\Repositories\SMSRepository;
use App\Models\CompagnieNotification;
use Illuminate\Support\Facades\Session;


class SiteController extends Controller
{

    private $activeTemplate;
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    public function index()
    {
        $count = Page::where('tempname', $this->activeTemplate)->where('slug', 'home')->count();
        if ($count == 0) {
            $page = new Page();
            $page->tempname = $this->activeTemplate;
            $page->name = 'HOME';
            $page->slug = 'home';
            $page->save();
        }

        $pageTitle = 'Home';
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'home')->first();

        return view($this->activeTemplate . 'home', compact('pageTitle', 'sections'));
    }

    public function pages($slug)
    {
        $page = Page::where('tempname', $this->activeTemplate)->where('slug', $slug)->firstOrFail();
        $pageTitle = $page->name;
        $sections = $page->secs;
        return view($this->activeTemplate . 'pages', compact('pageTitle', 'sections'));
    }


    public function contact()
    {
        $pageTitle = "Contact Us";
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'contact')->first();
        $content = Frontend::where('data_keys', 'contact.content')->first();

        return view($this->activeTemplate . 'contact', compact('pageTitle', 'sections', 'content'));
    }

    public function contactSubmit(Request $request)
    {
        $attachments = $request->file('attachments');
        $allowedExts = array('jpg', 'png', 'jpeg', 'pdf');

        $this->validate($request, [
            'name' => 'required|max:191',
            'email' => 'required|max:191',
            'subject' => 'required|max:100',
            'message' => 'required',
        ]);


        $random = getNumber();

        $ticket = new SupportTicket();
        $ticket->user_id = auth()->id() ?? 0;
        $ticket->name = $request->name;
        $ticket->email = $request->email;
        $ticket->priority = 2;


        $ticket->ticket = $random;
        $ticket->subject = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status = 0;
        $ticket->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title = 'A Nouvelle conversation ouverte ';
        $adminNotification->click_url = urlPath('admin.ticket.view', $ticket->id);
        $adminNotification->save();

        $message = new SupportMessage();
        $message->supportticket_id = $ticket->id;
        $message->message = $request->message;
        $message->save();

        $notify[] = ['success', 'Conversation créé avec succès!'];

        return redirect()->route('ticket.view', [$ticket->ticket])->withNotify($notify);
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language) $lang = 'en';
        session()->put('lang', $lang);
        return redirect()->back();
    }

    public function blog()
    {
        $pageTitle = 'Blog Page';
        $blogs = Frontend::where('data_keys', 'blog.element')->orderBy('id', 'desc')->paginate(getPaginate(16));
        $latestPost = Frontend::where('data_keys', 'blog.element')->orderBy('id', 'desc')->take(10)->get();
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'blog')->first();
        return view($this->activeTemplate . 'blog', compact('blogs', 'pageTitle', 'latestPost', 'sections'));
    }

    public function blogDetails($id, $slug)
    {
        $blog = Frontend::where('id', $id)->where('data_keys', 'blog.element')->firstOrFail();
        $pageTitle = "Blog Details";
        $latestPost = Frontend::where('data_keys', 'blog.element')->where('id', '!=', $id)->orderBy('id', 'desc')->take(10)->get();
        if (auth()->user()) {
            $layout = 'layouts.master';
        } else {
            $layout = 'layouts.frontend';
        }
        return view($this->activeTemplate . 'blog_details', compact('blog', 'pageTitle', 'layout', 'latestPost'));
    }

    public function policyDetails($id, $slug)
    {
        $pageTitle = 'Politique de confidentialité';
        $policy = Frontend::where('id', $id)->where('data_keys', 'policies.element')->firstOrFail();
        return view($this->activeTemplate . 'policy_details', compact('pageTitle', 'policy'));
    }

    public function cookieDetails()
    {
        $pageTitle = 'Cookie Details';
        $cookie = Frontend::where('data_keys', 'cookie_policy.content')->first();
        return view($this->activeTemplate . 'cookie_policy', compact('pageTitle', 'cookie'));
    }

    public function cookieAccept()
    {
        session()->put('cookie_accepted', true);
        return response()->json(['success' => 'Cookie accepté avec succès']);
    }

    public function ticket()
    {

        $pageTitle = 'Départs';
        $emptyMessage = 'Pas de disponibilité';

        $vehicles = Vehicle::active()->get();

        $compagnies = Compagnie::active()->get();

        $promo = Promotion::active()->first();

        $trips = Trip::with(['vehicle', 'compagnie', 'route', 'schedule', 'startFrom', 'endTo'])->where('status', 1)->paginate(getPaginate(10));

        if (auth()->user()) {
            $layout = 'layouts.master';
        } else {
            $layout = 'layouts.frontend';
        }

        $schedules = Schedule::all();
        $routes = RouteList::all();
        return view($this->activeTemplate . 'ticket', compact('pageTitle', 'compagnies', 'promo', 'vehicles', 'trips', 'routes', 'schedules', 'emptyMessage', 'layout'));
    }

    public function showSeat($id)
    {
        $trip = Trip::with(['vehicle', 'route', 'schedule', 'startFrom', 'endTo'])->where('status', 1)->where('id', $id)->firstOrFail();
        $pageTitle = $trip->compagnie->name . ' ' . $trip->title;
        $route     = $trip->route;
        $stoppageArr = $trip->route->stoppages;
        $stoppages = Counter::routeStoppages($stoppageArr);
        if (auth()->user()) {
            $layout = 'layouts.master';
        } else {
            $layout = 'layouts.frontend';
        }
        return view($this->activeTemplate . 'book_ticket', compact('pageTitle', 'trip', 'stoppages', 'layout'));
    }

    public function getTicketPrice(Request $request)
    {
        $ticketPrice       = TicketPrice::where('vehicle_route_id', $request->vehicle_route_id)->where('vehicle_id', $request->vehicle_id)->with('route')->first();
        $route              = $ticketPrice->route;
        $stoppages          = $ticketPrice->route->stoppages;
        $trip               = Trip::find($request->trip_id);
        $sourcePos         = array_search($request->source_id, $stoppages);
        $destinationPos    = array_search($request->destination_id, $stoppages);

        $bookedTicket  = BookedTicket::where('trip_id', $request->trip_id)->where('date_of_journey', Carbon::parse($request->date)->format('Y-m-d'))->whereIn('status', [1, 2])->get()->toArray();

        $startPoint = array_search($trip->start_from, array_values($trip->route->stoppages));
        $endPoint = array_search($trip->end_to, array_values($trip->route->stoppages));
        if ($startPoint < $endPoint) {
            $reverse = false;
        } else {
            $reverse = true;
        }

        if (!$reverse) {
            $can_go = ($sourcePos < $destinationPos) ? true : false;
        } else {
            $can_go = ($sourcePos > $destinationPos) ? true : false;
        }

        if (!$can_go) {
            $data = [
                'error' => 'Renseignez correctement le point de départ et le point d\'arriver svp.'
            ];
            return response()->json($data);
        }

        $sdArray  = [$request->source_id, $request->destination_id];
        $getPrice = $ticketPrice->prices()->where('source_destination', json_encode($sdArray))->orWhere('source_destination', json_encode(array_reverse($sdArray)))->first();

        if ($getPrice) {
            $price = $getPrice->price;
        } else {
            $price = [
                'error' => 'L\'administrateur ne peut pas fixer de prix pour cet itinéraire. Donc, vous ne pouvez pas acheter de billet pour ce voyage.'
            ];
        }
        $data['bookedSeats']        = $bookedTicket;
        $data['reqSource']         = $request->source_id;
        $data['reqDestination']    = $request->destination_id;
        $data['reverse']            = $reverse;
        $data['stoppages']          = $stoppages;
        $data['price']              = $price;
        return response()->json($data);
    }

    public function VerifyDate(Request $request)
    {

        $trip = Trip::findOrFail($request->trip_id);

        $place = BookedPlace::where('date_of_journey', Carbon::parse($request->date)->format('Y-m-d'))
            ->where('trip_id', $trip->id)
            ->where('hour_start_of_journey', Carbon::parse($trip->schedule->start_from)->format('H:i'))
            ->where('hour_end_of_journey', Carbon::parse($trip->schedule->end_at)->format('H:i'))
            ->first();

        //verification sur l'heure de voayge
        $hour = 'a';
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
                    return response()->json([
                        'message' => 'Voyage complet à cette heure.',
                        'nb' => 0,
                        'hour' => $hour,
                        'status' => 'error',
                    ], 200);
                }

                if ($request->nbplace > $place->nb_remaining) {
                    return response()->json([
                        'message' => 'Le nombre de place disponible est inferieur au nombre de place que vous avez renseigner. ',
                        'nb' => $place->nb_remaining,
                        'hour' => $hour,
                        'status' => 'warning',
                    ], 200);
                }

                return response()->json([
                    'message' => 'OK',
                    'nb' => $place->nb_remaining,
                    'hour' => $hour,

                    'status' => 'success',
                ], 200);
            } else {

                if ($request->nbplace  <= $trip->reserved_seat) {
                    return response()->json([
                        'message' => 'OK',
                        'nb' => $trip->reserved_seat,
                        'hour' => $hour,
                        'status' => 'success',
                    ], 200);
                } else {
                    return response()->json([
                        'message' => 'Le nombre de place disponible est inferieur au nombre de place que vous avez renseigner. ',
                        'nb' => $trip->reserved_seat,
                        'hour' => $hour,
                        'status' => 'warning',
                    ], 200);
                }
            }
        }
    }

    public function controllerBook(Request $request, $id, $type)
    {

        $request->validate([
            "date_of_journey" => "required|date",
            "seats"           => "required|integer",
        ], [
            "seats.required"  => "Le nombre de place doit être au mininum 1"
        ]);

        if (!in_array($type, ['wave', 'cinetPay']))
            return redirect()->back()->withNotify([['error', 'Veuillez réessayer.']]);



        //verfication de connexion
        if (!auth()->user()) {
            $notify[] = ['error', 'Connectez vous s\'il vous plait'];
            return redirect()->intended(route('user.login'))->withNotify($notify);
        }

        //comparaison des dates
        $date_of_journey  = Carbon::parse($request->date_of_journey);
        $today            = Carbon::today()->format('Y-m-d');
        if ($date_of_journey->format('Y-m-d') < $today) {
            $notify[] = ['error', 'La date du voyage ne peut pas être antérieure à aujourd\'hui.'];
            return redirect()->back()->withNotify($notify);
        }

        $dayOff =  $date_of_journey->format('w');

        $trip   = Trip::findOrFail($id);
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
        if ($date_of_journey->format('Y-m-d') == $today && Carbon::parse($trip->schedule->end_at)->format('H:i') <= Carbon::today()->format('H:i')) {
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
        $sdArray     = ['' . $trip->startFrom->id . '', '' . $trip->endTo->id . ''];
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
        } else {

            $restante = $trip->reserved_seat;

            if ($restante < $request->seats) {
                $notify[] = ['error', "Le maximun de place dans le car est $restante."];
                return back()->withNotify($notify);
            }
        }

        $array = [$request->date_of_journey, $request->seats, $ticketPrice->price];

        $trip = Trip::with(['vehicle', 'route', 'schedule', 'startFrom', 'endTo', 'assignedVehicle.vehicle'])->where('status', 1)->where('id', $id)->firstOrFail();
        $pageTitle = $trip->compagnie->name . ' ' . $trip->title;
        $stoppageArr = $trip->route->stoppages;
        $stoppages = Counter::routeStoppages($stoppageArr);
        $method = MethodPayment::find(1);
        $companions = Companion::where('user_id', auth()->id())->get();
        if (auth()->user()) {
            $layout = 'layouts.master';
        } else {
            $layout = 'layouts.frontend';
        }

        if ($type == 'wave')
            return view($this->activeTemplate . 'next_book_ticket_wave', compact('pageTitle', 'method', 'trip', 'array', 'stoppages', 'layout', 'companions', 'type'));
        else
            return view($this->activeTemplate . 'next_book_ticket', compact('pageTitle', 'method', 'trip', 'array', 'stoppages', 'layout', 'companions', 'type'));
    }

    public function ajaxVerifyBooket(Request $request)
    {

        $request->validate([
            "date_of_journey" => "required|date",
            "seats"           => "required|integer",
        ], [
            "seats.required"  => "Le nombre de place doit être au mininum 1"
        ]);

        //comparaison des dates
        $date_of_journey  = Carbon::parse($request->date_of_journey);
        $today            = Carbon::today()->format('Y-m-d');
        if ($date_of_journey->format('Y-m-d') < $today) {
            return response()->json([
                'message' => 'La date du voyage ne peut pas être antérieure à aujourd\'hui.',
                'status' => 'error',
            ], 200);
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
                return response()->json([
                    'message' => 'Pas de voyage disponible dans cette compagnie le ' . $date_of_journey->format('d-m-Y') . ' de ' . Carbon::parse($trip->schedule->start_from)->format('H:m') . ' à ' . Carbon::parse($trip->schedule->end_at)->format('H:m') . '.',
                    'status' => 'error',
                ], 200);
            }
        }

        //verification sur l'heure de voayge
        if ($date_of_journey->format('Y-m-d') == $today && Carbon::parse($trip->schedule->end_at)->format('H:i') <= Carbon::today()->format('H:i')) {
            return response()->json([
                'message' => 'Voyage déja en cours de préparation désolé!',
                'status' => 'error',
            ], 200);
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
            return response()->json([
                'message' => 'Sélectionnez correctement le point de départ et le point d\'arriver',
                'status' => 'error',
            ], 200);
        }

        //verification du prix du ticket
        $sdArray     = ['' . $trip->startFrom->id . '', '' . $trip->endTo->id . ''];
        $ticketPrice = TicketPrice::where('vehicle_id', $trip->vehicle->id)->where('vehicle_route_id', $route->id)->first();
        $getPrice    = $ticketPrice->prices()

            ->where('source_destination', json_encode($sdArray))
            ->orWhere('source_destination', json_encode(array_reverse($sdArray)))
            ->first();

        if (!$getPrice) {
            return response()->json([
                'message' => 'Sélection invalide.',
                'status' => 'error',
            ], 200);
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
                    return response()->json([
                        'message' => 'Plus de place disponible pour la journée.',
                        'status' => 'error',
                    ], 200);
                }
                return response()->json([
                    'message' => 'Le nombre de place restante de la journée du ' . Carbon::parse($place->date_of_journey)->format('d-m-Y') . ' de ' . Carbon::parse($place->hour_start_of_journey)->format('H:i') . ' à ' . Carbon::parse($place->hour_end_of_journey)->format('H:i') . ' est : ' . $place->nb_remaining . '.',
                    'status' => 'error',
                ], 200);
            }
        } else {

            $restante = $trip->reserved_seat;

            if ($restante < $request->seats) {
                return response()->json([
                    'message' => "Le maximun de place dans le car est $restante.",
                    'status' => 'error',
                ], 200);
            }
        }
        return response()->json([
            'message' => 'ok',
            'status' => 'success',
        ], 200);
    }

    public function bookTicket(Request $request, $id)
    {
        $attrs = $request->validate([
            "date_of_journey" => "required|date",
            "seats"           => "required|integer",
            // "gender" =>  'required|array|min:1',
            'data' => 'required',
            '_tr' => 'required',
        ], [
            "seats.required"  => "Le nombre de place doit être au mininum 1"
        ]);

        for ($i = 0; $i < $request->seats; $i++) {
            $data =  $request->validate([
                'first_name' . $i => 'required|string',
                'last_name'  . $i => 'required|string',
                'mobile'  . $i => 'required|string|max:10|min:10',
            ]);

            $attrs['first_name'][$i] = $data['first_name' . $i];
            $attrs['last_name'][$i] = $data['last_name' . $i];
            $attrs['mobile'][$i] = $data['mobile' . $i];
        }

        //verfication de connexion
        if (!auth()->user()) {
            $notify[] = ['error', 'Connectez vous s\'il vous plait'];
            return redirect()->intended(route('user.login'))->withNotify($notify);
        }

        //comparaison des dates
        $date_of_journey  = Carbon::parse($request->date_of_journey);
        $today            = Carbon::today()->format('Y-m-d');
        if ($date_of_journey->format('Y-m-d') < $today) {
            $notify[] = ['error', 'La date du voyage ne peut pas être antérieure à aujourd\'hui.'];
            return redirect()->back()->withNotify($notify);
        }

        $dayOff =  $date_of_journey->format('w');


        $trip   = Trip::findOrFail($id);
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
        if ($date_of_journey->format('Y-m-d') == $today && Carbon::parse($trip->schedule->end_at)->format('H:i') <= Carbon::today()->format('H:i')) {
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
        $sdArray     = ['' . $trip->startFrom->id . '', '' . $trip->endTo->id . ''];
        $ticketPrice = TicketPrice::where('vehicle_id', $trip->vehicle->id)->where('vehicle_route_id', $route->id)->first();
        $getPrice    = $ticketPrice->prices()
            ->where('source_destination', json_encode($sdArray))
            ->orWhere('source_destination', json_encode(array_reverse($sdArray)))
            ->first();

        if (!$getPrice) {
            $notify[] = ['error', 'Selection invalide'];
            return back()->withNotify($notify);
        }

        //verification du paiement
        if ($request->data['status'] != 'ACCEPTED') {
            return response()->json([
                'message' => 'Paiement non effectué',
                'status' => 'error',
            ], 200);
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
        } else {

            $restante = $trip->reserved_seat;

            if ($restante < $request->seats) {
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
        while ($i < $request->seats) {

            $passenger = new Passenger();
            $passenger->reference =  $pnr_numberP . $i;
            $passenger->user_id =  auth()->user()->id;
            $passenger->first_name = $data['first_name'][$i];
            $passenger->last_name = $data['last_name'][$i];
            $passenger->date_of_journey = Carbon::parse($request->date_of_journey)->format('Y-m-d');
            $passenger->person_sos = auth()->user()->person_sos;
            $passenger->mobile_person_sos = auth()->user()->mobile_person_sos;
            $passenger->mobile = $data['mobile'][$i];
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

            (new SMSRepository($passenger->mobile, "$passenger->reference"))->send();

            $i++;

        }

        //paiement
        $data = $request->data;

        $array = explode(' ', $data['payment_date']);
        $dateP = $array[0];
        $hourP = $array[1];

        $payment = new Payment();
        $payment->amount = $data['amount'];
        $payment->currency = $data['currency'];
        $payment->status = $data['status'];
        $payment->payment_method = $data['payment_method'];
        $payment->description = $data['description'];
        $payment->metadata = $data['metadata'];
        $payment->operator_id = $data['operator_id'];
        $payment->reference = $request->_tr;
        $payment->date_payment = $dateP;
        $payment->hour_payment = $hourP;
        $payment->payment_date = $data['payment_date'];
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

        return response()->json([
            'message' => 'Billet(s) reservé(s) avec succès',
            'status' => 'success',
        ], 200);
    }

    public function notifyBootTicket(Request $request)
    {
        $id_transaction = $request->cpm_trans_id;
        return response()->json([
            'message' => $id_transaction,
            'status' => 'success',
        ], 200);
    }

    public function tripSearch(Request $request)
    {
        if ($request->pickup && $request->destination && $request->pickup == $request->destination) {
            $notify[] = ['error', 'Veuillez sélectionner correctement le point de prise en charge et le point de destination.'];
            return redirect()->back()->withNotify($notify);
        }

        if ($request->date_of_journey && Carbon::createFromFormat('d/m/Y', $request->date_of_journey)->format('Y-m-d') < Carbon::now()->format('Y-m-d')) {
            $notify[] = ['error', 'La date du voyage ne peut pas être antérieure à aujourd\'hui.'];
            return redirect()->back()->withNotify($notify);
        }

        $trips = Trip::active();

        if ($request->pickup && $request->destination) {

            Session::flash('pickup', $request->pickup);
            Session::flash('destination', $request->destination);

            $pickup = $request->pickup;
            $destination = $request->destination;

            $trips = $trips->whereHas('startFrom', function ($route) use ($pickup) {
                $route->where('name', $pickup);
            })->whereHas('endTo', function ($route) use ($destination) {
                $route->where('name', $destination);
            });
        } else {

            if ($request->pickup) {

                Session::flash('pickup', $request->pickup);
                $pickup = $request->pickup;

                $trips = $trips->whereHas('startFrom', function ($route) use ($pickup) {
                    $route->where('name', $pickup);
                });
            }

            if ($request->destination) {

                Session::flash('destination', $request->destination);
                $destination = $request->destination;

                $trips = $trips->whereHas('endTo', function ($route) use ($destination) {
                    $route->where('name', $destination);
                });
            }
        }


        if ($request->routes) {
            $data = $request->routes;
            $trips = $trips->whereHas('route', function ($query) use ($data) {
                $query->whereIn('name', $data);
            });
        }

        if ($request->schedules) {
            $trips = $trips->whereIn('schedule_id', $request->schedules);
        }

        if ($request->compagnie) {
            $trips = $trips->whereIn('compagnie_id', $request->compagnie);
        }

        if ($request->date_of_journey) {
            Session::flash('date_of_journey', $request->date_of_journey);
            $dayOff = Carbon::createFromFormat('d/m/Y', $request->date_of_journey)->format('w');
            $trips = $trips->whereJsonDoesntContain('day_off', $dayOff);
        }

        $trips = $trips->with(['vehicle', 'route', 'schedule', 'startFrom', 'endTo', 'compagnie'])->where('status', 1)->paginate(getPaginate());

        $pageTitle = 'Résultat de la recherche';
        $emptyMessage = 'Pas de disponibilité';

        $promo = Promotion::active()->first();

        $schedules = Schedule::select('id', 'start_from', 'end_at')
            ->groupBy('end_at')
            ->get();

        $routes = RouteList::select('id', 'name')
            ->groupBy('name')
            ->get();

        $compagnies = Compagnie::active()->get();

        if (auth()->user()) {
            $layout = 'layouts.master';
        } else {
            $layout = 'layouts.frontend';
        }
        return view($this->activeTemplate . 'ticket', compact('pageTitle', 'trips', 'routes', 'compagnies', 'schedules', 'emptyMessage', 'layout'));
    }

    public function ticketSearch(Request $request)
    {
        dd($request->all());
        if ($request->pickup && $request->destination && $request->pickup == $request->destination) {
            $notify[] = ['error', 'Veuillez sélectionner correctement le point de prise en charge et le point de destination.'];
            return redirect()->back()->withNotify($notify);
        }
        if ($request->date_of_journey && Carbon::parse($request->date_of_journey)->format('Y-m-d') < Carbon::now()->format('Y-m-d')) {
            $notify[] = ['error', 'La date du voyage ne peut pas être antérieure à aujourd\'hui.'];
            return redirect()->back()->withNotify($notify);
        }

        $trips = Trip::active();

        if ($request->pickup && $request->destination) {

            Session::flash('pickup', $request->pickup);
            Session::flash('destination', $request->destination);
            //Session::flash('compagny', $request->compagny);

            $pickup = $request->pickup;
            $destination = $request->destination;
            //$compagny = $request->compagny;

            $trips = $trips->with('route')->get();
            $tripArray = array();

            foreach ($trips as $trip) {
                $startPoint = array_search($trip->start_from, array_values($trip->route->stoppages));
                $endPoint = array_search($trip->end_to, array_values($trip->route->stoppages));
                $pickup_point = array_search($pickup, array_values($trip->route->stoppages));
                $destination_point = array_search($destination, array_values($trip->route->stoppages));
                //$compagny_point = array_search($compagny , array_values($trip->route->stoppages));
                if ($startPoint < $endPoint) {
                    if ($pickup_point >= $startPoint && $pickup_point < $endPoint && $destination_point > $startPoint && $destination_point <= $endPoint) {
                        array_push($tripArray, $trip->id);
                    }
                } else {
                    $revArray = array_reverse($trip->route->stoppages);
                    $startPoint = array_search($trip->start_from, array_values($revArray));
                    $endPoint = array_search($trip->end_to, array_values($revArray));
                    $pickup_point = array_search($pickup, array_values($revArray));
                    $destination_point = array_search($destination, array_values($revArray));
                    if ($pickup_point >= $startPoint && $pickup_point < $endPoint && $destination_point > $startPoint && $destination_point <= $endPoint) {
                        array_push($tripArray, $trip->id);
                    }
                }
            }

            $trips = Trip::active()->whereIn('id', $tripArray);
        } else {
            if ($request->pickup) {
                Session::flash('pickup', $request->pickup);
                $pickup = $request->pickup;
                $trips = $trips->whereHas('route', function ($route) use ($pickup) {
                    $route->whereJsonContains('stoppages', $pickup);
                });
            }

            if ($request->destination) {
                Session::flash('destination', $request->destination);
                $destination = $request->destination;
                $trips = $trips->whereHas('route', function ($route) use ($destination) {
                    $route->whereJsonContains('stoppages', $destination);
                });
            }
        }

        if ($request->compagnie) {
            $trips = $trips->whereIn('compagnie_id', $request->compagnie);
        }

        if ($request->routes) {
            $trips = $trips->whereIn('vehicle_route_id', $request->routes);
        }

        if ($request->schedules) {
            $trips = $trips->whereIn('schedule_id', $request->schedules);
        }

        if ($request->date_of_journey) {
            Session::flash('date_of_journey', $request->date_of_journey);
            $dayOff = Carbon::parse($request->date_of_journey)->format('w');
            $trips = $trips->whereJsonDoesntContain('day_off', $dayOff);
        }

        $trips = $trips->with(['vehicle', 'route', 'schedule', 'startFrom', 'endTo', 'compagnie'])->where('status', 1)->paginate(getPaginate());

        $pageTitle = 'Résultat de la recherche';
        $emptyMessage = 'Pas de disponibilité';

        $promo = Promotion::active()->first();

        $schedules = Schedule::select('id', 'start_from', 'end_at')
            ->groupBy('end_at')
            ->get();

        $routes = VehicleRoute::select('id', 'name')
            ->groupBy('name')
            ->get();

        $compagnies = Compagnie::active()->get();

        if (auth()->user()) {
            $layout = 'layouts.master';
        } else {
            $layout = 'layouts.frontend';
        }
        return view($this->activeTemplate . 'ticket', compact('pageTitle', 'trips', 'routes', 'compagnies', 'schedules', 'emptyMessage', 'layout'));
    }

    public function placeholderImage($size = null)
    {
        $imgWidth = explode('x', $size)[0];
        $imgHeight = explode('x', $size)[1];
        $text = $imgWidth . '×' . $imgHeight;
        $fontFile = realpath('assets/font') . DIRECTORY_SEPARATOR . 'RobotoMono-Regular.ttf';
        $fontSize = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 175, 175, 175);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }
}
