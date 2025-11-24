<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Models\Compagnie;
use App\Models\FleetType;
use App\Models\SeatLayout;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageFleetController extends Controller
{
    public function seatLayouts(){
        $pageTitle = 'Seat Layouts';
        $emptyMessage = 'Aucune mise en page trouvée';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        $layouts = SeatLayout::where('compagnie_id',$compagnie->id)->orderBy('id','desc')->paginate(getPaginate());
        return view('personal.fleet.seat_layouts', compact('pageTitle', 'emptyMessage', 'layouts'));
    }

    public function seatLayoutStore(Request $request){
        $request->validate([
            'layout' => 'required'
        ]);

        $existLayout = SeatLayout::where('compagnie_id', Auth::guard('compagnie')->user()->id)->where('layout', $request->layout)->exists();

        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        if($existLayout)
        {
            $notify[] = ['error', 'Dispostion déja enregistrée.'];
            return back()->withNotify($notify);
        }

        $seatLayout = new SeatLayout();
        $seatLayout->layout = $request->layout;
        $seatLayout->compagnie_id =  $compagnie->id;
        $seatLayout->personal_id =  Auth::guard('personal')->user()->id;
        $seatLayout->save();
        $notify[] = ['success', 'Disposition de siège enregistrée avec succès.'];
        return back()->withNotify($notify);
    }

    public function seatLayoutUpdate(Request $request, $id){
        $request->validate([
            'layout' => 'required'
        ]);

        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        $existLayout = SeatLayout::where('compagnie_id', $compagnie->id)->where('layout', $request->layout)->exists();

        $seat = SeatLayout::find($request->id);

        if($existLayout > 0)
            if ($seat->layout != $request->layout) {
            {
                $notify[] = ['error', 'Dispostion déja enregistrée.'];
                return back()->withNotify($notify);
            }
        }

        $seat->layout = $request->layout;
        $seat->personal_id =  Auth::guard('personal')->user()->id;
        $seat->save();
        $notify[] = ['success', 'Disposition de siège modifiée avec succès.'];
        return back()->withNotify($notify);
    }

    public function seatLayoutDelete(Request $request){
        $request->validate(['id' => 'required|integer']);
        SeatLayout::find($request->id)->delete();
        $notify[] = ['success', 'Disposition supprimée avec succès.'];
        return back()->withNotify($notify);
    }


    public function fleetLists(){
        $pageTitle = 'Type de vehicule';
        $emptyMessage = 'Pas de type de vehicule';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $seatLayouts = SeatLayout::where('compagnie_id', $compagnie->id)->get();
        $fleetType = FleetType::orderBy('id','desc')->where('compagnie_id', $compagnie->id)->paginate(getPaginate());
        $facilities = getContent('amenities.element');
        return view('personal.fleet.type', compact('pageTitle', 'emptyMessage', 'fleetType', 'seatLayouts', 'facilities'));
    }

    public function fleetEnableDisabled(Request $request){
        $request->validate(['id' => 'required|integer']);
        $fleetType = FleetType::find($request->id);
        $fleetType->status = $fleetType->status == 1 ? 0 : 1;
        $fleetType->save();
        if($fleetType->status == 1){
            $notify[] = ['success', 'Type de vehicule activé avec succès.'];
        }else{
            $notify[] = ['success', 'Type de vehicule desactivé avec succès.'];
        }
        return back()->withNotify($notify);
    }

    public function vehicles(){
        $pageTitle = 'Les vehicules';
        $emptyMessage = 'Aucun véhicule trouvé';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $seatLayouts = SeatLayout::where('compagnie_id', $compagnie->id)->get();
        $vehicles = Vehicle::where('compagnie_id', $compagnie->id)->orderBy('id','desc')->paginate(getPaginate());
        return view('personal.fleet.vehicles', compact('pageTitle', 'emptyMessage', 'seatLayouts','vehicles',));
    }

    public function vehicleSearch(Request $request){
        $search = $request->search;
        $pageTitle = 'Vehicles - '. $search;
        $emptyMessage = 'Pas de véhicule';
        $fleetType = FleetType::where('status', 1)->orderBy('id','desc')->get();
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $vehicles = Vehicle::with('fleetType')->where('compagnie_id', $compagnie->id)->where('register_no', $search)->orderBy('id','desc')->paginate(getPaginate());
        return view('compagnie.fleet.vehicles', compact('pageTitle', 'emptyMessage', 'vehicles', 'fleetType', 'search'));
    }

    public function vehiclesStore(Request $request){
        $this->validate($request,[
            'nick_name'         => 'required|string',

            'register_no'       => 'required|string|unique:vehicles',
            'engine_no'         => 'required|string|unique:vehicles',
            'model_no'          => 'required|string',
            'chasis_no'         => 'required|string|unique:vehicles',
            'seat_layout' => 'required',
            'deck'        => 'required|numeric|gt:0',
        ]);
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);


        $vehicle = new Vehicle();
        $vehicle->nick_name = $request->nick_name;
        $vehicle->register_no = $request->register_no;
        $vehicle->engine_no = $request->engine_no;
        $vehicle->chasis_no = $request->chasis_no;
        $vehicle->model_no = $request->model_no;
        $vehicle->compagnie_id = $compagnie->id;
        $vehicle->personal_id = Auth::guard('personal')->user()->id;
        $vehicle->seat_layout = $request->seat_layout;
        $vehicle->deck = $request->deck;
        $vehicle->save();

        $notify[] = ['success', 'Vehicule enregistré avec succès.'];
        return back()->withNotify($notify);
    }

    public function vehiclesUpdate(Request $request,$id){
        $this->validate($request,[
            'nick_name' => 'required|string',
            'register_no' => 'required|string|unique:vehicles,register_no,'.$id,
            'engine_no' => 'required|string|unique:vehicles,engine_no,'.$id,
            'model_no' => 'required|string',
            'chasis_no'  => 'required|string|unique:vehicles,chasis_no,'.$id,
            'seat_layout' => 'required',
            'deck'   => 'required|numeric|gt:0',
        ]);

        $vehicle = Vehicle::find($id);
        $vehicle->nick_name = $request->nick_name;
        $vehicle->fleet_type_id = $request->fleet_type;
        $vehicle->register_no = $request->register_no;
        $vehicle->engine_no = $request->engine_no;
        $vehicle->chasis_no = $request->chasis_no;
        $vehicle->model_no = $request->model_no;
        $vehicle->seat_layout = $request->seat_layout;
        $vehicle->deck = $request->deck;
        $vehicle->save();

        $notify[] = ['success', 'Vehicule modifié avec succès.'];
        return back()->withNotify($notify);
    }

    public function vehiclesActiveDisabled(Request $request){
        $request->validate(['id' => 'required|integer']);

        $vehicle = Vehicle::find($request->id);
        $vehicle->status = $vehicle->status == 1 ? 0 : 1;
        $vehicle->save();
        if($vehicle->status == 1){
            $notify[] = ['success', 'Vehicle activé avec succès.'];
        }else{
            $notify[] = ['success', 'Vehicle desactivé avec succès.'];
        }
        return back()->withNotify($notify);
    }
}
