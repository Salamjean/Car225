<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SeatLayout;
use App\Models\FleetType;
use App\Models\Vehicle;

class ManageFleetController extends Controller
{


    public function vehicles(){
        $pageTitle = 'Les vehicules';
        $emptyMessage = 'Aucun véhicule trouvé';
        $vehicles = Vehicle::orderBy('id','desc')->paginate(getPaginate());
        return view('admin.fleet.vehicles', compact('pageTitle', 'emptyMessage', 'vehicles'));
    }

    public function vehicleSearch(Request $request){
        $search = $request->search;
        $pageTitle = 'Vehicles - '. $search;
        $emptyMessage = 'Pas de véhicule';
        $vehicles = Vehicle::where('register_no', $search)->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.fleet.vehicles', compact('pageTitle', 'emptyMessage', 'vehicles', 'search'));
    }

}
