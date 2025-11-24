<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Models\BookedTicket;
use App\Models\Compagnie;
use App\Models\FleetType;
use App\Models\TicketPrice;
use App\Models\TicketPriceByStoppage;
use App\Models\Vehicle;
use App\Models\VehicleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VehicleTicketController extends Controller
{

    public function search(Request $request, $scope){
        $search = $request->search;
        $pageTitle = '';
        $emptyMessage = 'No search result was found.';

        $ticket = BookedTicket::where('pnr_number', $search);
        switch ($scope) {
            case 'pending':
                $pageTitle .= 'Pending Ticket Search';
                break;
            case 'booked':
                $pageTitle .= 'Booked Ticket Search';
                break;
            case 'rejected':
                $pageTitle .= 'Rejected Ticket Search';
                break;
            case 'list':
                $pageTitle .= 'Ticket Booking History Search';
                break;
        }
        $tickets = $ticket->with(['trip', 'pickup', 'drop', 'user'])->paginate(getPaginate());
        $pageTitle .= ' - ' . $search;

        return view('personal.ticket.log', compact('pageTitle', 'search', 'scope', 'emptyMessage', 'tickets'));
    }

    public function ticketPriceList(){
        $pageTitle = "Liste des tickes";
        $emptyMessage = "Aucun prix de billet trouvé";
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $vehicles = Vehicle::active()->where('compagnie_id', $compagnie->id)->get();
        $routes = VehicleRoute::active()->where('compagnie_id', $compagnie->id)->get();
        $prices = TicketPrice::where('compagnie_id', $compagnie->id)->with(['vehicle', 'route'])->orderBy('id', 'desc')->paginate(getPaginate());
        return view('personal.trip.ticket.price_list', compact('pageTitle', 'emptyMessage', 'prices' ,'vehicles', 'routes'));
    }

    public function ticketPriceCreate(){
        $pageTitle = "Ajout de prix de ticket";
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $vehicles = Vehicle::active()->where('compagnie_id', $compagnie->id)->get();
        $routes = VehicleRoute::active()->where('compagnie_id', $compagnie->id)->get();
        return view('personal.trip.ticket.add_price', compact('pageTitle', 'vehicles', 'routes'));
    }

    public function ticketPriceEdit($id){
        $pageTitle = "Modification de prix de ticket";
        $ticketPrice = TicketPrice::with(['prices', 'route.startFrom' , 'route.endTo'])->findOrfail($id);
        $stoppageArr = $ticketPrice->route->stoppages;
        $stoppages = stoppageCombination($stoppageArr, 2);
        return view('personal.trip.ticket.edit_price', compact('pageTitle', 'ticketPrice' , 'stoppages'));
    }

    public function getRouteData(Request $request){
        $route      = VehicleRoute::where('id', $request->vehicle_route_id)->where('status', 1)->first();
        $check      = TicketPrice::where('vehicle_route_id', $request->vehicle_route_id)->where('vehicle_id', $request->vehicle_id)->first();
        if($check) {
            return response()->json(['error'=> trans('Vous avez ajouté des prix pour ce type de flotte sur cet itinéraire')]);
        }
        $stoppages  = array_values($route->stoppages);
        $stoppages  = stoppageCombination($stoppages, 2);
        return view('personal.trip.ticket.route_data', compact('stoppages', 'route'));
    }



    public function ticketPriceStore(Request $request){
        $validation_rule = [
            'vehicle'    => 'required|integer|gt:0',
            'route'         => 'required|integer|gt:0',
            'main_price'    => 'required|numeric',
            'price'         => 'sometimes|required|array|min:1',
            'price.*'       => 'sometimes|required|numeric',
        ];
        $messages = [
            'main_price'            => 'Price for Source to Destination',
            'price.*.required'      => 'All Price Fields are Required',
            'price.*.numeric'       => 'All Price Fields Should Be a Number',
        ];

        $validator = Validator::make($request->except('_token'), $validation_rule, $messages);
        $validator->validate();

        $check = TicketPrice::where('vehicle_id', $request->vehicle)->where('vehicle_route_id', $request->route)->first();
        if($check){
            $notify[] = ['error', 'Les duplication ne sont pas autorisé'];
            return back()->withNotify($notify);
        }

        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);


        $create = new TicketPrice();
        $create->vehicle_id = $request->vehicle;
        $create->vehicle_route_id = $request->route;
        $create->price = $request->main_price;
        $create->compagnie_id =  $compagnie->id;
        $create->personal_id =  Auth::guard('personal')->user()->id;
        $create->save();

        foreach($request->price as $key=>$val){
            $idArray = explode('-', $key);
            $priceByStoppage = new TicketPriceByStoppage();
            $priceByStoppage->ticket_price_id = $create->id;
            $priceByStoppage->source_destination = $idArray;
            $priceByStoppage->price = $val;
            $priceByStoppage->save();
        }
        $notify[] = ['success', 'Ticket price added successfully'];
        return back()->withNotify($notify);
    }

    public function ticketPriceUpdate(Request $request, $id){

        $request->validate([
            'price'   => 'required|numeric',
        ]);

        if($id == 0){
            $source_destination[0] = $request->source;
            $source_destination[1] = $request->destination;
            $ticketPrice = TicketPriceByStoppage::whereJsonContains('source_destination' , $source_destination)->first();
            if($ticketPrice){
                $ticketPrice->price = $request->price;
                $ticketPrice->save();
            }else{
                $ticketPrice = new TicketPriceByStoppage();
                $ticketPrice->ticket_price_id = $request->ticket_price;
                $ticketPrice->source_destination = $source_destination;
                $ticketPrice->price = $request->price;
                $ticketPrice->save();
            }
        }else{
            $prices = TicketPriceByStoppage::findOrFail($id);
            $prices->price = $request->price;
            $prices->save();
        }

        $notify = ['success' => true, 'message'=>'Price Updated Successfully'];
        return response()->json($notify);
    }

    public function ticketPriceDelete(Request $request){
        $request->validate(['id' => 'required|integer']);

        $data = TicketPrice::where('id', $request->id)->first();
        $data->prices()->delete();
        $data->delete();

        $notify[] = ['success', 'Price Deleted Successfully'];
        return redirect()->back()->withNotify($notify);
    }

    public function checkTicketPrice(Request $request){
        $check = TicketPrice::where('vehicle_route_id', $request->vehicle_route_id)->where('vehicle_id', $request->vehicle_id)->first();

        if(!$check){
            return response()->json(['error' => 'Le prix du billet n’a pas encore été ajouté pour cette combinaison flotte-itinéraire. Veuillez ajouter le prix du billet avant de créer un voyage.']);
        }
    }
}
