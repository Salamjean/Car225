<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Wave;
use App\Models\BookedPlace;
use App\Models\BookedTicket;
use App\Models\City;
use App\Models\Compagnie;
use App\Models\CompagnieNotification;
use App\Models\Passenger;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\PromotionItem;
use App\Models\RouteList;
use App\Models\Schedule;
use App\Models\TicketPrice;
use App\Models\Trip;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\VerificationPayment;
use App\Sms\SMSTemplate;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TripController extends Controller
{

    public function cities()
    {

        $cities = City::all();

        return response([
            'status' => 'success',
            'data' => [
                'cities' => $cities
            ]
        ], 200);
    }

    public function tripSearch(Request $request)
    {
        if ($request->pickup && $request->destination && $request->pickup == $request->destination)
            return response()->json(['message', 'Veuillez sélectionner correctement le point de prise en charge et le point de destination.'], 403);

        if ($request->date_of_journey && $request->date_of_journey < Carbon::now()->format('Y-m-d'))
            return response()->json(['message', 'La date du voyage ne peut pas être antérieure à aujourd\'hui.'], 403);

        $trips = Trip::active();

        if ($request->pickup && $request->destination) {

            $pickup = $request->pickup;
            $destination = $request->destination;

            $trips = $trips->whereHas('startFrom', function ($route) use ($pickup) {
                $route->where('name', $pickup);
            })->whereHas('endTo', function ($route) use ($destination) {
                $route->where('name', $destination);
            });
        } else {

            if ($request->pickup) {

                $pickup = $request->pickup;

                $trips = $trips->whereHas('startFrom', function ($route) use ($pickup) {
                    $route->where('name', $pickup);
                });
            }

            if ($request->destination) {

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
            $dayOff = Carbon::createFromFormat('Y-m-d', $request->date_of_journey)->format('w');
            $trips = $trips->whereJsonDoesntContain('day_off', $dayOff);
        }

        $trips = $trips->with(['vehicle', 'route', 'schedule', 'startFrom', 'endTo', 'compagnie'])->where('status', 1)->get();

        foreach ($trips as $key => $trip) {

            $trip->price = (TicketPrice::where('vehicle_id', $trip->vehicle->id)->where('vehicle_route_id', $trip->route->id)->first())->price;

            if (promotion($trip->compagnie_id))
                $trip->applyTransferFee = applyTransferFee($trip->price  + bonusKKs());

            $trip->applyTransferFeeAndPromotion =  applyTransferFeeAndPromotion($trip->compagnie_id, $trip->price + bonusKKs());

            $start = Carbon::parse($trip->schedule->start_from);
            $end = Carbon::parse($trip->schedule->end_at);
            $trip->diff = ($start->diff($end))->format('%H:%I');
        }

        $schedules = Schedule::select('id', 'start_from', 'end_at')
            ->groupBy('end_at')
            ->get();

        $routes = RouteList::select('id', 'name')
            ->groupBy('name')
            ->get();

        $compagnies = Compagnie::active()->get();

        return response([
            'data' => [
                'trips' => $trips,
                'routes' => $routes,
                'compagnies' => $compagnies,
                'schedules' => $schedules,
            ]
        ], 200);
    }


}
