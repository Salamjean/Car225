<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Compagnie;
use App\Models\Counter;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CounterController extends Controller
{

    public function counters(){
        $pageTitle = 'Toutes les villes';
        $emptyMessage = 'Aucun Ville trouvé';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $counters = Counter::where('compagnie_id', $compagnie->id)->paginate(getPaginate());
        $cities = City::all();
        return view('personal.counter.list', compact('pageTitle','emptyMessage','counters', 'cities'));
    }

    public function counterStore(Request $request){

        $request->validate([
            'name' => 'required',
            'mobile' => 'required|numeric'
        ]);

        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        $existName = Counter::where('compagnie_id', $compagnie->id)->where('name', $request->name)->exists();

        if($existName)
        {
            $notify[] = ['error', 'Nom de la ville déja enregistré.'];
            return back()->withNotify($notify);
        }

        $counter = new Counter();
        $counter->name      =  $request->name;
        $counter->location  =  $request->location;
        $counter->mobile    =  $request->mobile;
        $counter->compagnie_id    =  $compagnie->id;
        $counter->personal_id    =  Auth::guard('personal')->user()->id;
        $counter->save();

        $notify[] = ['success', 'Ville enregistrée avec succès.'];
        return back()->withNotify($notify);
    }

    public function counterUpdate(Request $request, $id){
        $request->validate([
            'name' => 'required',
            'mobile' => 'required|numeric'
        ]);

        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        $existName = Counter::where('compagnie_id', $compagnie->id)->where('name', $request->name)->exists();

        $counter = Counter::find($id);

        if($existName > 0)
            if ($counter->name != $request->name) {
            {
                $notify[] = ['error', 'Nom de la ville déja enregistré.'];
                return back()->withNotify($notify);
            }
        }

        $counter->name      =  $request->name;
        $counter->location  =  $request->location;
        $counter->mobile    =  $request->mobile;
        $counter->personal_id    =  Auth::guard('personal')->user()->id;

        $counter->save();

        $notify[] = ['success', 'Ville modfiée avec succès.'];
        return back()->withNotify($notify);
    }

    public function counterActiveDisabled(Request $request){
        $request->validate(['id' => 'required|integer']);

        $counter = Counter::find($request->id);
        $counter->status = $counter->status == 1 ? 0 : 1;
        $counter->save();

        if($counter->status == 1){
            $notify[] = ['success', 'Counter active successfully.'];
        }else{
            $notify[] = ['success', 'Counter disabled successfully.'];
        }

        return back()->withNotify($notify);
    }

    public function counterDelete(Request $request){
        $request->validate(['id' => 'required|integer']);

        $counter = Counter::find($request->id);
        $counter->delete();

        $notify[] = ['success', 'Ville supprimée avec succès.'];

        return back()->withNotify($notify);
    }

    public function storeStation(Request $request)
    {
        $request->validate([
            'station_name' => 'required|string|unique:stations,station_name',
            'counter_id'  => 'required|exists:counters,id',
            'mobile' => 'required|numeric',
            'location' => 'nullable|string',
        ]);

        $station = new Station();
        $station->station_name = $request->station_name;
        $station->counter_id = $request->counter_id;
        $station->mobile = $request->mobile;
        $station->location = $request->location;
        $station->save();

        return back()->withNotify(['success', 'Gare ajouté avec succès.']);
    }

    public function updateStation(Request $request, $id)
    {
        $request->validate([
            'station_name' => 'required|string',
            'mobile' => 'required|numeric',
            'location' => 'nullable|string',
        ]);

        $station = Station::findOrFail($id);
        $station->station_name = $request->station_name;
        $station->mobile = $request->mobile;
        $station->location = $request->location;
        $station->save();

        return back()->withNotify(['success', 'Gare modifié avec succès.']);
    }

    public function statusStation($id)
    {

        $counter = Station::find($id);
        $counter->status = $counter->status == 'enabled' ? 'disabled' : 'enabled';
        $counter->save();

        if ($counter->status == 'enabled') {
            $notify[] = ['success', 'Gare activé sur la plateforme.'];
        } else {
            $notify[] = ['success', 'Gare desactivé sur la plateforme.'];
        }

        return back()->withNotify($notify);
    }
}
