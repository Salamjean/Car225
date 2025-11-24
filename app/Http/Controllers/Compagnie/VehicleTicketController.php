<?php

namespace App\Http\Controllers\Compagnie;

use App\Http\Controllers\Controller;
use App\Models\BookedTicket;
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

        return view('compagnie.ticket.log', compact('pageTitle', 'search', 'scope', 'emptyMessage', 'tickets'));
    }

    public function ticketPriceList(){
        $pageTitle = "Liste des tickes";
        $emptyMessage = "Aucun prix de billet trouvé";
        $vehicles = Vehicle::active()->where('compagnie_id', Auth::guard('compagnie')->user()->id)->get();
        $routes = VehicleRoute::active()->where('compagnie_id', Auth::guard('compagnie')->user()->id)->get();
        $prices = TicketPrice::where('compagnie_id', Auth::guard('compagnie')->user()->id)->with(['vehicle', 'route'])->orderBy('id', 'desc')->paginate(getPaginate());
        return view('compagnie.trip.ticket.price_list', compact('pageTitle', 'emptyMessage', 'prices' ,'vehicles', 'routes'));
    }

    public function ticketPriceCreate(){
        $pageTitle = "Ajout de prix de ticket";
        $vehicles = Vehicle::active()->where('compagnie_id', Auth::guard('compagnie')->user()->id)->get();
        $routes = VehicleRoute::active()->where('compagnie_id', Auth::guard('compagnie')->user()->id)->get();
        return view('compagnie.trip.ticket.add_price', compact('pageTitle', 'vehicles', 'routes'));
    }

    public function ticketPriceEdit($id){
        $pageTitle = "Modification de prix de ticket";
        $ticketPrice = TicketPrice::with(['prices', 'route.startFrom' , 'route.endTo'])->findOrfail($id);

        return view('compagnie.trip.ticket.edit_price', compact('pageTitle', 'ticketPrice' ));
    }

    public function getRouteData(Request $request){
        $route      = VehicleRoute::where('id', $request->vehicle_route_id)->where('status', 1)->first();
        $check      = TicketPrice::where('vehicle_route_id', $request->vehicle_route_id)->where('vehicle_id', $request->vehicle_id)->first();
        if($check) {
            return response()->json(['error'=> trans('Prix de billet déjà enregisté')]);
        }
        $stoppages  = array_values($route->stoppages);
        $stoppages  = stoppageCombination($stoppages, 2);
        return view('compagnie.trip.ticket.route_data', compact('stoppages', 'route'));
    }



    public function ticketPriceStore(Request $request){
        $validation_rule = [
            'vehicle'    => 'required|integer|gt:0',
            'route'         => 'required|integer|gt:0',
            'main_price'    => 'required|numeric',
        ];
        $messages = [
            'main_price'            => 'Veuillez entrer le prix svp.',
        ];

        $validator = Validator::make($request->except('_token'), $validation_rule, $messages);
        $validator->validate();

        $check = TicketPrice::where('vehicle_id', $request->vehicle)->where('vehicle_route_id', $request->route)->first();
        if($check){
            $notify[] = ['error', 'Les duplication ne sont pas autorisé'];
            return back()->withNotify($notify);
        }

        $create = new TicketPrice();
        $create->vehicle_id = $request->vehicle;
        $create->vehicle_route_id = $request->route;
        $create->price = $request->main_price;
        $create->compagnie_id =  Auth::guard('compagnie')->user()->id;
        $create->personal_id =  null;
        $create->save();

        $notify[] = ['success', 'Ticket price added successfully'];
        return back()->withNotify($notify);
    }

    public function ticketPriceUpdate(Request $request, $id){

        $request->validate([
            'price'   => 'required|numeric',
        ]);

        $ticketPrice = TicketPrice::findOrfail($id);
        $ticketPrice->price = $request->price;
        $ticketPrice->save();

        $notify[] = ['success', 'Price Updated Successfully'];
        return redirect('/compagnie/manage/ticket-price')->withNotify($notify);

    }

    public function ticketPriceDelete(Request $request){
        $request->validate(['id' => 'required|integer']);

        $data = TicketPrice::where('id', $request->id)->first();
        // $data->prices()->delete();
        // $data->delete();

        $notify[] = ['success', 'Price Deleted Successfully'];
        return redirect()->back()->withNotify($notify);
    }

    public function checkTicketPrice(Request $request){
        $check = TicketPrice::where('vehicle_route_id', $request->vehicle_route_id)->where('vehicle_id', $request->vehicle_id)->first();

        if(!$check){
            return response()->json(['error' => 'Veuillez ajouter le prix du billet avant d\'enregistrer le voyage.']);
        }
    }
}
