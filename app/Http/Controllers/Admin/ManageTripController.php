<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssignedVehicle;
use Illuminate\Http\Request;
use App\Models\VehicleRoute;
use App\Models\Counter;
use App\Models\FleetType;
use App\Models\Schedule;
use App\Models\Trip;
use Carbon\Carbon;

class ManageTripController extends Controller
{
    public function routeList(){
        $pageTitle = 'Les routes';
        $emptyMessage = 'Route non trouvée';
        $routes = VehicleRoute::with(['startFrom','endTo'])->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.trip.route.list', compact('pageTitle', 'routes', 'emptyMessage'));
    }



    public function schedules(){
        $pageTitle = 'Heure du trajet';
        $emptyMessage = 'Aucun horaire trouvé';
        $schedules = Schedule::orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.trip.schedule', compact('pageTitle','emptyMessage', 'schedules'));
    }

    public function trips(){
        $pageTitle = "Tous les voyages";
        $emptyMessage = "No trip found";
        $routes = VehicleRoute::where('status', 1)->get();

        $schedules = Schedule::where('status', 1)->get();

        $stoppages = Counter::where('status', 1)->get();

        $trips = Trip::orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.trip.trip', compact('pageTitle', 'emptyMessage', 'trips' , 'routes', 'schedules', 'stoppages'));
    }


}
