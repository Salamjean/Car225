<?php

namespace App\Http\Controllers\Compagnie;

use App\Http\Controllers\Controller;
use App\Models\AssignedVehicle;
use App\Models\Counter;
use App\Models\FleetType;
use App\Models\RouteList;
use App\Models\Schedule;
use App\Models\Trip;
use App\Models\Vehicle;
use App\Models\VehicleRoute;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageTripController extends Controller
{
    public function routeList(){
        $pageTitle = 'Les routes';
        $emptyMessage = 'Route non trouvée';
        $routes = VehicleRoute::with(['startFrom','endTo'])->where('compagnie_id', Auth::guard('compagnie')->user()->id)->orderBy('id', 'desc')->paginate(getPaginate());
        $stoppages = Counter::active()->get();
        return view('compagnie.trip.route.list', compact('pageTitle', 'routes', 'emptyMessage', 'stoppages'));
    }

    public function routeCreate(){
        $pageTitle = 'Création d\'une route';
        $stoppages = Counter::active()->where('compagnie_id', Auth::guard('compagnie')->user()->id)->get();
        return view('compagnie.trip.route.create', compact('pageTitle', 'stoppages'));
    }

    public function routeStore(Request $request){
        $request->validate([
            'start_from' => 'required|integer|gt:0',
            'end_to' => 'required|integer|gt:0',
            'distance' => 'required',
            'time' => 'required',
            'stoppages' => 'nullable|array|min:1',
            'stoppages.*' => 'nullable|integer|gt:0',
        ],[
            'stoppages.*.integer' => 'Invalid Stoppage Field'
        ]);

        if($request->start_from == $request->end_to){
            $notify[] = ['error', 'Le point de départ et le point d\'arrivée ne peuvent pas être identiques'];
            return back()->withNotify($notify);
        }

        $existRoute = VehicleRoute::where('start_from', $request->start_from)->where('end_to', $request->end_to)->where('compagnie_id', Auth::guard('compagnie')->user()->id)->exists();

        if ($existRoute)
        {
            $notify[] = ['error', 'Route déja existant dans vos données!'];
            return back()->withNotify($notify);
        }

        $stoppages = $request->stoppages ? array_filter($request->stoppages):[];

        if (!in_array($request->start_from, $stoppages)) {
            array_unshift($stoppages, $request->start_from);
        }

        if (!in_array($request->end_to, $stoppages)) {
            array_push($stoppages, $request->end_to);
        }

        $counterStart = Counter::findOrFail($request->start_from);
        $counterEnd = Counter::findOrFail($request->end_to);

        $route = new VehicleRoute();
        $route->name = "$counterStart->name - $counterEnd->name";
        $route->start_from = $request->start_from;
        $route->end_to = $request->end_to;
        $route->personal_id = null;
        $route->stoppages  = array_unique($stoppages);
        $route->distance = $request->distance;
        $route->time = $request->time;
        $route->compagnie_id = Auth::guard('compagnie')->user()->id;
        $route->save();

        $route_list_exist = RouteList::where('name', "$counterStart->name - $counterEnd->name") ->exists();

        if (!$route_list_exist)
        {
            $route_list = new RouteList();
            $route_list -> name = "$counterStart->name - $counterEnd->name";
            $route_list -> save();
        }

        $notify[] = ['success', 'Route enregistré avec succès!'];
        return redirect('/compagnie/manage/route')->withNotify($notify);
    }

    public function routeEdit($id){
        $route = VehicleRoute::findOrFail($id);
        $pageTitle = 'Modification des données d\'une route - ' . $route->name;
        $allStoppages = Counter::active()->where('compagnie_id', Auth::guard('compagnie')->user()->id)->get();

        $stoppagesArray = $route->stoppages;
        $pos = array_search($route->start_from, $stoppagesArray);
        unset($stoppagesArray[$pos]);
        $pos = array_search($route->end_to, $stoppagesArray);
        unset($stoppagesArray[$pos]);

        if(!empty($stoppagesArray)){

            $stoppages = Counter::active()->where('compagnie_id', Auth::guard('compagnie')->user()->id)->whereIn('id', $stoppagesArray)
                ->orderByRaw("field(id,".implode(',',$stoppagesArray).")")
                ->get();
        }else{
            $stoppages = [];
        }
        return view('compagnie.trip.route.edit', compact('pageTitle', 'stoppages', 'route', 'allStoppages'));
    }

    public function routeUpdate(Request $request, $id){
        $request->validate([
            'start_from' => 'required|integer|gt:0',
            'end_to' => 'required|integer|gt:0',
            'distance' => 'required',
            'time' => 'required',

        ]);

        if($request->start_from == $request->end_to){
            $notify[] = ['error', 'Le point de départ et le point d\'arrivée ne peuvent pas être identiques'];
            return back()->withNotify($notify);
        }


        $route = VehicleRoute::findOrFail($id);

        $counterStart = Counter::findOrFail($request->start_from);
        $counterEnd = Counter::findOrFail($request->end_to);


        $existRoute = VehicleRoute::where('start_from', $request->start_from)->where('end_to', $request->end_to)->where('compagnie_id', Auth::guard('compagnie')->user()->id)->exists();

        if($existRoute > 0)
        if ($route->start_from != $request->start_from && $route->end_to != $request->end_to) {
            {
                $notify[] = ['error', 'Route déja existant dans vos données.'];
                return back()->withNotify($notify);
            }
        }

        $actually = $route->name;

        $route->name = "$counterStart->name - $counterEnd->name";
        $route->start_from = $request->start_from;
        $route->end_to = $request->end_to;
        $route->personal_id = null;
        $route->distance = $request->distance;
        $route->time = $request->time;
        $route->save();



        $route_list_exist = RouteList::where('name', "$counterStart->name - $counterEnd->name") ->exists();

        if (!$route_list_exist)
        {
            $route_list = new RouteList();
            $route_list -> name = "$counterStart->name - $counterEnd->name";
            $route_list -> save();
        }

        $routes = VehicleRoute::where('name', $actually)->count();

        if ($routes == 0)
        {
            $verify = RouteList::where('name', $actually)->first();
            if ($verify)
                $verify->delete();
        }


        $notify[] = ['success', 'Données de la route modfiée avec succès'];
        return redirect('/compagnie/manage/route')->withNotify($notify);
    }

    public function routeActiveDisabled(Request $request){
        $request->validate(['id' => 'required|integer']);

        $route = VehicleRoute::find($request->id);
        $route->status = $route->status == 1 ? 0 : 1;
        $route->save();

        if($route->status == 1){
            $notify[] = ['success', 'Route activée avec succès'];
        }else{
            $notify[] = ['success', 'Route desactivée avec succès'];
        }

        return back()->withNotify($notify);
    }

    public function schedules(){
        $pageTitle = 'Horaires';
        $emptyMessage = 'Aucun horaire trouvé';
        $schedules = Schedule::orderBy('id', 'desc')->where('compagnie_id', Auth::guard('compagnie')->user()->id)->paginate(getPaginate());
        return view('compagnie.trip.schedule', compact('pageTitle','emptyMessage', 'schedules'));
    }

    public function schduleStore(Request $request){
        $request->validate([
            'start_from'   => 'required|date_format:H:i',
            'end_at'       => 'required|date_format:H:i',
        ]);

        $check = Schedule::where('compagnie_id', Auth::guard('compagnie')->user()->id)
            ->where('start_from', Carbon::parse($request->start_from)->format('H:i:s'))
            ->where('end_at', Carbon::parse($request->end_at)->format('H:i:s'))
            ->first();

        if($check){
            $notify[] = ['error', 'Horaire existant dans vos données!'];
            return redirect()->back()->withNotify($notify);
        }

        $schedule = new Schedule();
        $schedule->start_from = $request->start_from;
        $schedule->end_at = $request->end_at;
        $schedule->personal_id = null;
        $schedule->compagnie_id = Auth::guard('compagnie')->user()->id;
        $schedule->save();

        $notify[] = ['success', 'Horaire enregistré avec succès!'];
        return back()->withNotify($notify);
    }

    public function schduleUpdate(Request $request, $id){
        $request->validate([
            'start_from'   => 'required|date_format:H:i',
            'end_at'       => 'required|date_format:H:i',
        ]);


        $check = Schedule::where('start_from', Carbon::parse($request->start_from)->format('H:i:s'))->where('end_at', Carbon::parse($request->end_at)->format('H:i:s'))->first();

        if($check && $check->id != $id){
            $notify[] = ['error', 'Horaire existant dans vos données!'];
            return back()->withNotify($notify);
        }

        $schdule = Schedule::find($id);
        $schdule->start_from = $request->start_from;
        $schdule->end_at = $request->end_at;
        $schdule->personal_id = null;
        $schdule->save();

        $notify[] = ['success', 'Horaire modifié avec succès'];
        return back()->withNotify($notify);
    }

    public function schduleActiveDisabled(Request $request){
        $request->validate(['id' => 'required|integer']);

        $schdule = Schedule::find($request->id);
        $schdule->status = $schdule->status == 1 ? 0 : 1;
        $schdule->save();

        if($schdule->status == 1){
            $notify[] = ['success', 'Horaire activé'];
        }else{
            $notify[] = ['success', 'Horaire desactivé'];
        }

        return back()->withNotify($notify);
    }

    public function trips(){
        $pageTitle = "Tous les voyages";
        $emptyMessage = "Pas de voyage trouvé";
        $vehicles = Vehicle::where('compagnie_id', Auth::guard('compagnie')->user()->id)->where('status', 1)->get();
        $routes = VehicleRoute::where('compagnie_id', Auth::guard('compagnie')->user()->id)->where('status', 1)->get();
        $schedules = Schedule::where('compagnie_id', Auth::guard('compagnie')->user()->id)->where('status', 1)->get();
        $stoppages = Counter::where('compagnie_id', Auth::guard('compagnie')->user()->id)->where('status', 1)->get();

        $counters = Counter::where('compagnie_id', Auth::guard('compagnie')->user()->id)->with('personal')->with('stations')->get();


        $trips = Trip::with(['vehicle', 'route', 'schedule'])->where('compagnie_id', Auth::guard('compagnie')->user()->id)->orderBy('id', 'desc')->paginate(getPaginate());

        return view('compagnie.trip.trip', compact('pageTitle', 'emptyMessage', 'trips' ,'vehicles','counters', 'routes', 'schedules', 'stoppages'));
    }

    public function tripStore(Request $request){

        $attrs = $request->validate([
            'title'      => 'required',
            'vehicle' => 'required|integer|gt:0',
            'route'      => 'required|integer|gt:0',
            'schedule'   => 'required|integer|gt:0',
            'start_from' => 'required',
            'end_to'     => 'required',

        ]);

        if (preg_match('/^(\d+)-(\d+)$/', $attrs['start_from'], $matches)) {
            $attrs['station_start_from'] = $matches[2];
            $attrs['start_from'] = $matches[1];
        }

        if (preg_match('/^(\d+)-(\d+)$/', $attrs['end_to'], $matches)) {
            $attrs['station_end_to'] = $matches[2];
            $attrs['end_to'] = $matches[1];
        }

        $trip = new Trip();
        $trip->title = $request->title;

        $trip->vehicle_route_id = $attrs['route'];
        $trip->schedule_id = $attrs['schedule'];
        $trip->start_from = $attrs['start_from'];
        $trip->end_to = $attrs['end_to'];
        $trip->station_start_from = isset($attrs['station_start_from']) ? $attrs['station_start_from'] : null;
        $trip->station_end_to = isset($attrs['station_end_to']) ? $attrs['station_end_to'] : null;
        $trip->day_off = [];

        $trip->reference = 'V-' . getTrx(6);

        $trip->compagnie_id = Auth::guard('compagnie')->user()->id;
        $trip->personal_id = null;

        $vehicle = Vehicle::find($attrs['vehicle']);

        $trip->vehicle_id = $vehicle->id;
        $trip->reserved_seat = $vehicle->deck;

        $trip->save();

        $notify[] = ['success', 'Voyage sauvegardé avec succès'];
        return back()->withNotify($notify);
    }

    public function tripUpdate(Request $request, $id){
        $request->validate([
            'title'      => 'required',
            'vehicle' => 'required|integer|gt:0',
            'route'      => 'required|integer|gt:0',
            'schedule'   => 'required|integer|gt:0',
            'start_from' => 'required|integer|gt:0',
            'end_to'     => 'required|integer|gt:0',
        ]);

        $trip = Trip::find($id);
        $trip->title = $request->title;
        $trip->vehicle = $request->vehicle;
        $trip->vehicle_route_id = $request->route;
        $trip->schedule_id = $request->schedule;
        $trip->start_from = $request->start_from;
        $trip->end_to = $request->end_to;
        $trip->day_off = $request->day_off ?? [];
        $trip->personal_id = null;
        $trip->save();

        $notify[] = ['success', 'Données sur voyage modifié avec succès'];
        return back()->withNotify($notify);
    }

    public function tripActiveDisable(Request $request){
        $request->validate(['id' => 'required|integer']);

        $trip = Trip::find($request->id);
        $trip->status = $trip->status == 1 ? 0 : 1;
        $trip->personal_id = null;
        $trip->save();

        if($trip->status == 1){
            $notify[] = ['success', 'Voyage activé'];
        }else{
            $notify[] = ['success', 'Voyage desactivé'];
        }

        return back()->withNotify($notify);
    }

}
