<?php

namespace App\Http\Controllers\Compagnie;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\BookedPlace;
use App\Models\BookedTicket;
use App\Models\Compagnie;
use App\Models\CompagnieBank;
use App\Models\CompagnieNotification;
use App\Models\Counter;
use App\Models\Deposit;
use App\Models\Passenger;
use App\Models\Payment;
use App\Models\Trip;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\Vehicle;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class CompagnieController extends Controller
{
    public function dashboard ()
    {
        $pageTitle = 'Dashboard';

        $widget['trips_today_count'] = BookedPlace::where('date_of_journey', date('Y-m-d'))->where('compagnie_id', Auth::guard('compagnie')->user()->id)->count();
        $widget['trips_history_count'] = BookedPlace::where('compagnie_id', Auth::guard('compagnie')->user()->id)->count();
        $widget['trips_new_count'] = BookedPlace::where('date_of_journey', '>=', date('Y-m-d'))->where('compagnie_id', Auth::guard('compagnie')->user()->id)->count();
        $widget['balance'] = Auth::guard('compagnie')->user()->balance;
        $widget['payment_today'] = Payment::where('compagnie_id', Auth::guard('compagnie')->user()->id)->where('date_payment', date('Y-m-d'))->sum('amount');
        $widget['payment_list'] = Payment::where('compagnie_id', Auth::guard('compagnie')->user()->id)->get()->count();
        $widget['new_notifications'] = CompagnieNotification::where('compagnie_id', Auth::guard('compagnie')->user()->id)->where('read_status', 0)->count();

        $emptyMessagePlaces = 'Pas de tickets reservé';
        $places = Passenger::where('compagnie_id', Auth::guard('compagnie')->user()->id)
            ->orderByDESC('created_at')
            ->with('trip')
            ->take(6)
            ->get();

        // Revenue Graph
            //test avec status == 0 : rejected
        $revenue = Passenger::where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))->where('status', 1)
            ->where('compagnie_id', Auth::guard('compagnie')->user()->id)
            ->selectRaw('sum(sub_total) as totalPrice')
            ->selectRaw('DATE(created_at) day')
            ->groupBy('day')->get();

        $revenues['jour'] = collect([]);
        $revenues['somme'] = collect([]);
        $revenue->map(function ($item) use ($revenues) {
            $revenues['jour']->push(date('d M', strtotime($item->day)));
            $revenues['somme']->push($item->totalPrice + 0);
        });

        return view('compagnie.dashboard', compact('pageTitle', 'revenues','widget', 'places', "emptyMessagePlaces"));

    }

    public function profile()
    {
        $pageTitle = 'Profile';
        $compagnie = Auth::guard('compagnie')->user();
        $bank = CompagnieBank::where('compagnie_id', $compagnie->id)->first();

        return view('compagnie.profile', compact('pageTitle', 'compagnie', 'bank'));
    }

    public function profileUpdate(Request $request)
    {


        $this->validate($request, [
            'name' => 'required',
            'adresse' => 'required',
            'mobile' => 'required',
        ]);



        $user = Auth::guard('compagnie')->user();


        if ($request->hasFile('image')) {
            try {
                $old = $user->image ?: null;
                $user->image = uploadImage($request->image, imagePath()['cover']['compagnie']['path'], imagePath()['cover']['compagnie']['size'], $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'L\'image n\'a pas pu se télécharger correctement.'];
                return back()->withNotify($notify);
            }
        }

        if ($request->hasFile('logo')) {
            try {
                $o = $user->logo ?: null;
                $user->logo = uploadImage($request->logo, imagePath()['logo']['compagnie']['path'], imagePath()['logo']['compagnie']['size'], $o);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'L\'image n\'a pas pu se télécharger correctement.'];
                return back()->withNotify($notify);
            }
        }

        $user->name = $request->name;
        $user->address = $request->adresse;
        $user->mobile = $request->mobile;
        $user->country_code = $request->country_code;
        $user->comfirm_payment_personal = $request->comfirm_payment_personal ? 1 : 0;

        $user->save();


        $notify[] = ['success', 'Votre profile a été modifié avec succès.'];
        return redirect()->route('compagnie.profile')->withNotify($notify);
    }

    public function password()
    {
        $pageTitle = 'Paramettre de mot de passe';
        $compagnie = Auth::guard('compagnie')->user();
        return view('compagnie.password', compact('pageTitle', 'compagnie'));
    }

    public function passwordUpdate(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'password' => 'required|min:4|confirmed',
        ]);

        $user = Auth::guard('compagnie')->user();
        if (!Hash::check($request->old_password, $user->password)) {
            $notify[] = ['error', 'Password do not match !!'];
            return back()->withNotify($notify);
        }
        $user->password = bcrypt($request->password);

        $user->save();

        $notify[] = ['success', 'Mot de passe changé avec succès.'];

        return redirect()->route('compagnie.password')->withNotify($notify);
    }

    public function notifications(){
        $notifications = CompagnieNotification::orderBy('id','desc')->with('user')->paginate(getPaginate());
        $pageTitle = 'Notifications';
        return view('compagnie.notifications',compact('pageTitle','notifications'));
    }

    public function notificationRead($id){
        $notification = CompagnieNotification::findOrFail($id);
        $notification->read_status = 1;
        $notification->save();
        return redirect($notification->click_url);
    }

    public function readAll(){
        CompagnieNotification::where('read_status',0)->update([
            'read_status'=> 1
        ]);
        $notify[] = ['success','Notifications lues avec succès'];
        return back()->withNotify($notify);
    }

    public function storeRIB(Request $request)
    {
        $this->validate($request, [
            'iban' => 'required|min:28|max:28',
            'bic' => 'required|min:5',
            'name_bank' => 'required|min:3',
            'url_support_attachment' => 'required|mimes:pdf|max:10000'
        ]);

        $user = Auth::guard('compagnie')->user();

        $path = imagePath()['rib']['path'];
        if ($request->hasFile('url_support_attachment')) {
            try {
                $url = uploadFile($request->url_support_attachment, $path);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Impossible de télécharger votre ' . $request->url_support_attachment];
                return back()->withNotify($notify)->withInput();
            }
        }

        $bank  = new CompagnieBank();
        $bank->name_bank = $request->name_bank;
        $bank->bic = $request->bic;
        $bank->iban = $request->iban;
        $bank->url_support_attachment = $url;
        $bank->status = 0;
        $bank->compagnie_id = $user->id;
        $bank->personal_id = null;
        $bank->save();

        $adminNotification = new AdminNotification();
        $adminNotification->compagnie_id = $user->id;
        $adminNotification->compagnie_bank_id = $bank->id;
        $adminNotification->title = 'Demande de confirmation du RIB';
        $adminNotification->click_url = urlPath('admin.compagnie.rib.confirm',$bank->id);
        $adminNotification->save();

        $notify[] = ['success', 'RIB en cours de véfication par l\'administrateur.'];
        return redirect()->route('compagnie.profile')->withNotify($notify);
    }
    public function updateRIB(Request $request)
    {
        $this->validate($request, [
            'iban' => 'required|min:28|max:28',
            'bic' => 'required|min:5',
            'name_bank' => 'required|min:3',
            'url_support_attachment' => 'required|mimes:pdf|max:10000'
        ]);

        $user = Auth::guard('compagnie')->user();

        $bank = CompagnieBank::where('compagnie_id', $user->id)->first();

        $path = imagePath()['rib']['path'];
        if ($request->hasFile('url_support_attachment')) {
            try {
                $url = uploadFile($request->url_support_attachment, $path, null, $bank->url_support_attachment);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Impossible de télécharger votre ' . $request->url_support_attachment];
                return back()->withNotify($notify)->withInput();
            }
        }

        $bank->name_bank = $request->name_bank;
        $bank->bic = $request->bic;
        $bank->iban = $request->iban;
        $bank->url_support_attachment = $url;
        $bank->personal_id = null;
        $bank->status = 0;
        $bank->save();

        $exist = AdminNotification::where('compagnie_bank_id', $bank->id)->first();
        if ($exist)
        {
            $exist->delete();
        }

        $adminNotification = new AdminNotification();
        $adminNotification->compagnie_id = $user->id;
        $adminNotification->compagnie_bank_id = $bank->id;
        $adminNotification->title = 'Demande de confirmation du RIB';
        $adminNotification->click_url = urlPath('admin.compagnie.rib.confirm',$bank->id);
        $adminNotification->save();

        $notify[] = ['success', 'RIB en cours de véfication par l\'administrateur.'];
        return redirect()->route('compagnie.profile')->withNotify($notify);
    }

    public function storeMobilePayment(Request $request)
    {
        $this->validate($request, [
            'payment_method' => 'required',
            'payment_mobile' => 'required',
        ]);

        $user = Auth::guard('compagnie')->user();

        $user->payment_method = $request->payment_method;
        $user->payment_mobile = $request->payment_mobile;
        $user->payment_status = 0;
        //send sms <> default
        $user->payment_code_confirm = 12345;
        $user->save();

        $notify[] = ['success', 'Veuillez confirmé.'];
        return redirect()->route('compagnie.profile')->withNotify($notify);
    }

    public function updateMobilePayment(Request $request)
    {
        $this->validate($request, [
            'payment_method' => 'required',
            'payment_mobile' => 'required',
        ]);

        $user = Auth::guard('compagnie')->user();

        $user->payment_method = $request->payment_method;
        $user->payment_mobile = $request->payment_mobile;
        $user->payment_status = 0;
        //send sms <> default
        $user->payment_code_confirm = 12345;
        $user->save();

        $notify[] = ['success', 'Code OPT envoyé par SMS.'];
        return redirect()->route('compagnie.profile')->withNotify($notify);
    }

    public function mobilePaymentConfirm(Request $request)
    {
        $this->validate($request, [
            'code_confirm' => 'required|max:5|min:5',
        ]);

        $user = Auth::guard('compagnie')->user();

        if ($user->payment_code_confirm == $request->code_confirm)
        {

            $responseLogin =  $this->loginCinetPay();

            if ($responseLogin['message'] != 'OPERATION_SUCCES')
            {
                $notify[] = ['error', 'Erreur, Veuillez contact l\'administrateur.'];
                return redirect()->route('compagnie.profile')->withNotify($notify);
            }

            $token = $responseLogin['data']['token'];

            $responseContact = $this->storeContactCinetPay($token, $user->payment_mobile, $user->name, $user->username, $user->email);

            if ($responseContact['message'] != 'OPERATION_SUCCES')
            {
                $notify[] = ['error', 'Erreur, Numéro de téléphone invalide. Veuillez contact l\'administrateur.'];
                return redirect()->route('compagnie.profile')->withNotify($notify);
            }

            //$sendResponse = $this->transferPaymentCinetPay($token, $user->payment_mobile, $user->balance, 'http://127.0.0.1/notify', $user->id);

            $user->payment_status = 1;
            $user->save();

            $notify[] = ['success', 'Numéro de transaction validé.'];
            return redirect()->route('compagnie.profile')->withNotify($notify);
        }

        $notify[] = ['error', 'Code OPT Incorrect.'];
        return redirect()->route('compagnie.profile')->withNotify($notify);
    }

}
