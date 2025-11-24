<?php

namespace App\Http\Controllers;

use App\Lib\GoogleAuthenticator;
use App\Models\GeneralSetting;
use App\Models\BookedTicket;
use App\Models\Companion;
use App\Models\MethodPayment;
use App\Models\Passenger;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UserController extends Controller
{

    private $activeTemplate;

    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    public function home()
    {
        $pageTitle = 'Tableau de bord';
        $emptyMessage = 'Pas de voyage réservé.';
        $user = auth()->user();
        $widget['booked'] = Passenger::where('user_id', $user->id)->where('status', 1)->count();
        $widget['point'] = $user->point;
        $widget['total_point'] = $user->total_point;

        $passengers = Passenger::with(['trip.vehicle', 'trip.startFrom', 'trip.endTo', 'trip.schedule', 'pickup', 'drop'])
            ->where('user_id', auth()->user()->id)
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        $qrP['item'] = collect([]);
        $qrP['qr'] = collect([]);
        $passengers->map(function ($item) use ($qrP) {

            $qrP['item']->push($item);
            $qrP['qr']->push(QrCode::generate(
                "$item->reference - $item->first_name $item->last_name \n $item->mobile",
            ));
        });


        return view($this->activeTemplate . 'user.dashboard', compact('pageTitle', 'qrP', 'passengers', 'widget', 'emptyMessage'));
    }

    public function profile()
    {
        $pageTitle = "Profile Setting";
        $user = Auth::user();
        return view($this->activeTemplate . 'user.profile_setting', compact('pageTitle', 'user'));
    }

    public function submitProfile(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'person_sos' => 'required|string|max:50',
            'mobile' => 'required|string|max:10|min:10',
            'mobile_person_sos' => 'required|string|max:10|min:10',
            'address' => 'sometimes|required|max:80',
            'state' => 'sometimes|required|max:80',
            'zip' => 'sometimes|required|max:40',
            'city' => 'sometimes|required|max:50',
            'image' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])]
        ], [
            'firstname.required' => 'Le nom est obligatoire',
            'lastname.required' => 'Le prénom est obligatoire',
            'mobile.required' => 'Le numéro de téléphone est obligatoire',
            'person_sos.required' => 'Renseignez le nom de la personne à contacter en cas d\'urgence svp.',
            'mobile_person_sos.required' => 'Renseignez le numéro de la personne à contacter en cas d\'urgence svp.',
        ]);


        $user = Auth::user();

        $in['firstname'] = $request->firstname;
        $in['lastname'] = $request->lastname;
        $in['mobile'] = $request->mobile;
        $in['person_sos'] = $request->person_sos;
        $in['mobile_person_sos'] = $request->mobile_person_sos;

        $in['address'] = [
            'address' => $request->address,
            'state' => $request->state,
            'zip' => $request->zip,
            'country' => @$user->address->country,
            'city' => $request->city,
        ];


        if ($request->hasFile('image')) {
            $location = imagePath()['profile']['user']['path'];
            $size = imagePath()['profile']['user']['size'];
            $filename = uploadImage($request->image, $location, $size, $user->image);
            $in['image'] = $filename;
        }
        $user->fill($in)->save();

        $companion = Companion::where('user_id', $user->id)->where('alias', 'Moi-même')->first();

        if($companion){

            $companion->alias =  $request->firstname . ' ' .  $request->lastname;
            $companion->firstname =   $request->firstname;
            $companion->lastname =   $request->lastname;
            $companion->save();

        }



        $notify[] = ['success', 'Profile modifié avec succès.'];
        return back()->withNotify($notify);
    }

    public function changePassword()
    {
        $pageTitle = 'Change password';
        return view($this->activeTemplate . 'user.password', compact('pageTitle'));
    }

    public function submitPassword(Request $request)
    {

        $password_validation = Password::min(6);
        $general = GeneralSetting::first();
        if ($general->secure_password) {
            $password_validation = $password_validation->mixedCase()->numbers()->symbols()->uncompromised();
        }

        $this->validate($request, [
            'current_password' => 'required',
            'password' => ['required', 'confirmed', $password_validation]
        ]);


        try {
            $user = auth()->user();
            if (Hash::check($request->current_password, $user->password)) {
                $password = Hash::make($request->password);
                $user->password = $password;
                $user->save();
                $notify[] = ['success', 'Password changes successfully'];
                return back()->withNotify($notify);
            } else {
                $notify[] = ['error', 'The password doesn\'t match!'];
                return back()->withNotify($notify);
            }
        } catch (\PDOException $e) {
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify);
        }
    }

    public function ticketHistory()
    {
        $pageTitle = 'Booking History';
        $emptyMessage = 'No booked ticket found';
        $passengers = Passenger::with(['trip.vehicle', 'trip.startFrom', 'trip.endTo', 'trip.schedule', 'pickup', 'drop'])->where('user_id', auth()->user()->id)->orderBy('id', 'desc')->paginate(getPaginate());
        return view($this->activeTemplate . 'user.booking_history', compact('pageTitle', 'emptyMessage', 'passengers'));
    }

    public function printTicket($id)
    {
        $pageTitle = "Impression";
        $passenger = Passenger::with(['trip.vehicle', 'trip.startFrom', 'trip.endTo', 'trip.schedule', 'pickup', 'drop', 'user'])->where('user_id', auth()->user()->id)->findOrFail($id);

        if ($passenger->status == 1) {
            $method_payment =   'Payer en ligne';
        }
        if ($passenger->status == 2) {
            $method_payment =   'Payer en espece';
        }
        $stationEntTo = $passenger->trip->endToStation ? ' ( ' . $passenger->trip->endToStation->station_name . ' ) ' : '';
        $stationStartFrom = $passenger->trip->startFromStation ? ' ( ' . $passenger->trip->startFromStation->station_name . ' ) ' : '';
        $qrP = QrCode::generate(
            $passenger->bookedTicket->reference . "::" . $passenger->reference . "::" . $passenger->first_name . "::" . $passenger->last_name . "::" . $method_payment . "::" . $passenger->trip->startFrom->name . $stationStartFrom  . "::" . $passenger->trip->endTo->name . $stationEntTo . "::" . $passenger->ticket_count . "::" . $passenger->unit_price . "::" . $passenger->sub_total . "::" . showDateTime($passenger->date_of_journey, 'd-m-Y') . "::" . showDateTime($passenger->trip->schedule->end_at, 'H:i'),
        );

        $ticket = $passenger;

        return view($this->activeTemplate . 'user.print_ticket', compact('ticket', 'qrP', 'pageTitle'));
    }

    public function pursuePayment($reference)
    {
        $passenger = Passenger::where('reference', $reference)->first();
        if (!$passenger) {
            $notify[] = 'Réessayez plus tard.';
            return redirect()->route('ticket')->withNotify($notify);
        }
        session()->put('reference', $passenger->reference);
        $methodPayment = MethodPayment::all();

        $pageTitle = 'Mode de paiements';
        $passenger = Passenger::where('user_id', auth()->user()->id)->orderBy('id', 'desc')->first();
        return view($this->activeTemplate . 'user.payment.deposit', compact('methodPayment', 'pageTitle', 'passenger'));
    }
}
