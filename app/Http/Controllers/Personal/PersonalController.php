<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\BookedPlace;
use App\Models\Compagnie;
use App\Models\CompagnieBank;
use App\Models\CompagnieNotification;
use App\Models\Passenger;
use App\Models\Payment;
use App\Models\Personal;
use App\Models\PersonalNotification;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PersonalController extends Controller
{
    public function dashboard ()
    {
        $pageTitle = 'Dashboard';

        $personal = Auth::guard('personal')->user();
        $compagnie = Compagnie::findOrFail($personal->compagnie_id);

        $widget['passenger_today'] = Passenger::where('date_of_journey', date('Y-m-d'))->where('compagnie_id', $personal->compagnie_id)->count();
        $widget['passenger_list'] = Passenger::where('compagnie_id', $personal->compagnie_id)->count();

        $widget['trips_today_count'] = BookedPlace::where('date_of_journey', date('Y-m-d'))->where('compagnie_id', $personal->compagnie_id)->count();
        $widget['trips_history_count'] = BookedPlace::where('compagnie_id', $personal->compagnie_id)->count();
        $widget['trips_new_count'] = BookedPlace::where('date_of_journey', '>=', date('Y-m-d'))->where('compagnie_id', $personal->compagnie_id)->count();

        $widget['balance'] = $compagnie->balance;$widget['payment_today'] = Payment::where('compagnie_id', $personal->compagnie_id)->where('date_payment', date('Y-m-d'))->sum('amount');
        $widget['payment_list'] = Payment::where('compagnie_id', $personal->compagnie_id)->get()->count();

        $widget['new_notifications'] = PersonalNotification::where('personal_id', Auth::guard('personal')->user()->id)->where('read_status', 0)->count();


        $emptyMessagePlaces = 'Pas de tickets reservé';
        $places = Passenger::where('compagnie_id', $personal->compagnie_id)
            ->orderByDESC('created_at')
            ->with('trip')
            ->take(6)
            ->get();

        // Revenue Graph
        //test avec status == 0 : rejected
        $revenue = Passenger::where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))->where('status', 1)
            ->where('compagnie_id',$personal->compagnie_id)
            ->selectRaw('sum(sub_total) as totalPrice')
            ->selectRaw('DATE(created_at) day')
            ->groupBy('day')->get();

        $revenues['jour'] = collect([]);
        $revenues['somme'] = collect([]);
        $revenue->map(function ($item) use ($revenues) {
            $revenues['jour']->push(date('d M', strtotime($item->day)));
            $revenues['somme']->push($item->totalPrice + 0);
        });

        return view('personal.dashboard', compact('pageTitle', 'revenues','widget', 'places', "emptyMessagePlaces"));

    }

    public function profile()
    {
        $pageTitle = 'Profile';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $personal = Personal::findOrFail(Auth::guard('personal')->user()->id);

        $bank = CompagnieBank::where('compagnie_id', $compagnie->id)->first();

        return view('personal.profile', compact('pageTitle',  'compagnie','personal',  'bank'));
    }

    public function profileUpdate(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'mobile' => 'required',
            'image' => ['nullable','image',new FileTypeValidate(['jpg','jpeg','png'])],
        ]);
        $user = Auth::guard('personal')->user();


        if ($request->hasFile('image')) {
            try {
                $old = $user->image ?: null;
                $user->image = uploadImage($request->image, imagePath()['personal']['personal']['path'], imagePath()['personal']['personal']['size'], $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Image could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }

        $user->name = $request->name;
        $user->mobile = $request->mobile;

        $user->save();


        $notify[] = ['success', 'Votre profile a été modifié avec succès.'];
        return redirect()->route('personal.profile')->withNotify($notify);
    }

    public function password()
    {
        $pageTitle = 'Paramettre de mot de passe';
        $personal = Auth::guard('personal')->user();
        return view('personal.password', compact('pageTitle', 'personal'));
    }

    public function passwordUpdate(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = Auth::guard('personal')->user();
        if (!Hash::check($request->old_password, $user->password)) {
            $notify[] = ['error', 'Mot de passe incorrecte !!'];
            return back()->withNotify($notify);
        }
        $user->password = bcrypt($request->password);

        $user->save();

        $notify[] = ['success', 'Mot de passe changé avec succès.'];

        return redirect()->route('personal.password')->withNotify($notify);
    }

    public function notifications(){
        $notifications = PersonalNotification::orderBy('id','desc')->with('user')->paginate(getPaginate());
        $pageTitle = 'Notifications';
        return view('personal.notifications',compact('pageTitle','notifications'));
    }

    public function notificationRead($id){
        $notification = PersonalNotification::findOrFail($id);
        $notification->read_status = 1;
        $notification->save();
        return redirect($notification->click_url);
    }

    public function readAll(){
        PersonalNotification::where('read_status',0)->update([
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

        $user = Auth::guard('personal')->user();
        $compagnie = Compagnie::findOrFail($user->compagnie_id);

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
        $bank->personal_id = Auth::guard('personal')->user()->id;
        $bank->url_support_attachment = $url;
        $bank->compagnie_id = $user->id;

        if ($compagnie->comfirm_payment_personal == '1'){

            $compagnieNotification = new CompagnieNotification();
            $compagnieNotification->personal_id = $user->id;
            $compagnieNotification->compagnie_id = $compagnie->id;
            $compagnieNotification->compagnie_bank_id = $bank->id;
            $compagnieNotification->title = "Demande de confirmation du RIB par le personel $user->name";
            $compagnieNotification->click_url = urlPath('compagnie.personal.confirmRib', $bank->id);
            $compagnieNotification->save();

            $bank->status = 2;
            $bank->save();

            $notify[] = ['success', 'RIB en cours de véfication par votre Super.'];
            return redirect()->route('personal.profile')->withNotify($notify);

        }else{

            $compagnieNotification = new CompagnieNotification();
            $compagnieNotification->personal_id = $user->id;
            $compagnieNotification->compagnie_id = $compagnie->id;
            $compagnieNotification->compagnie_bank_id = $bank->id;
            $compagnieNotification->title = "RIB envoyé par le personel $user->name chez l'administrateur du site pour confirmation.";
            $compagnieNotification->click_url = urlPath('compagnie.personal.confirmRib', $bank->id);
            $compagnieNotification->save();

            $adminNotification = new AdminNotification();
            $adminNotification->compagnie_id = $user->id;
            $adminNotification->compagnie_bank_id = $bank->id;
            $adminNotification->title = 'Demande de confirmation du RIB';
            $adminNotification->click_url = urlPath('admin.compagnie.rib.confirm',$bank->id);
            $adminNotification->save();

            $bank->status = 0;
            $bank->save();

            $notify[] = ['success', 'RIB en cours de véfication par l\'administrateur.'];
            return redirect()->route('personal.profile')->withNotify($notify);

        }


    }
    public function updateRIB(Request $request)
    {
        $this->validate($request, [
            'iban' => 'required|min:28|max:28',
            'bic' => 'required|min:5',
            'name_bank' => 'required|min:3',
            'url_support_attachment' => 'required|mimes:pdf|max:10000'
        ]);

        $user = Auth::guard('personal')->user();
        $compagnie = Compagnie::findOrFail($user->compagnie_id);

        $bank = CompagnieBank::where('compagnie_id', $compagnie->id)->first();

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
        $bank->personal_id = Auth::guard('personal')->user()->id;
        $bank->url_support_attachment = $url;

        $exist = CompagnieNotification::where('compagnie_bank_id', $bank->id)->first();
        if ($exist){ $exist->delete(); }


        if ($compagnie->comfirm_payment_personal == 1) {

            $compagnieNotification = new CompagnieNotification();
            $compagnieNotification->personal_id = $user->id;
            $compagnieNotification->compagnie_id = $compagnie->id;
            $compagnieNotification->compagnie_bank_id = $bank->id;
            $compagnieNotification->title = "Demande de confirmation du RIB par le personel $user->name";
            $compagnieNotification->click_url = urlPath('compagnie.personal.confirmRib', $bank->id);
            $compagnieNotification->save();

            $bank->status = 2;
            $bank->save();

            $notify[] = ['success', 'RIB en cours de véfication par votre Super.'];
            return redirect()->route('personal.profile')->withNotify($notify);

        }else{

            $compagnieNotification = new CompagnieNotification();
            $compagnieNotification->personal_id = $user->id;
            $compagnieNotification->compagnie_id = $compagnie->id;
            $compagnieNotification->compagnie_bank_id = $bank->id;
            $compagnieNotification->title = "RIB envoyé par le personel $user->name chez l'administrateur du site pour confirmation.";
            $compagnieNotification->click_url = urlPath('compagnie.personal.confirmRib', $bank->id);
            $compagnieNotification->save();

            $exist = AdminNotification::where('compagnie_bank_id', $bank->id)->first();
            if ($exist){ $exist->delete(); }

            $adminNotification = new AdminNotification();
            $adminNotification->compagnie_id = $user->id;
            $adminNotification->compagnie_bank_id = $bank->id;
            $adminNotification->title = 'Demande de confirmation du RIB';
            $adminNotification->click_url = urlPath('admin.compagnie.rib.confirm',$bank->id);
            $adminNotification->save();

            $bank->status = 0;
            $bank->save();

            $notify[] = ['success', 'RIB en cours de véfication par l\'administrateur.'];
            return redirect()->route('personal.profile')->withNotify($notify);
        }

    }

    public function storeMobilePayment(Request $request)
    {
        $this->validate($request, [
            'payment_method' => 'required',
            'payment_mobile' => 'required',
        ]);

        $user = Auth::guard('personal')->user();
        $compagnie = Compagnie::findOrFail($user->compagnie_id);

        $compagnie->payment_method = $request->payment_method;
        $compagnie->payment_mobile = $request->payment_mobile;
        $compagnie->payment_status = 0;
        //send sms <> default
        $compagnie->payment_code_confirm = 12345;
        $compagnie->save();

        $notify[] = ['success', 'Veuillez confirmé.'];
        return redirect()->route('personal.profile')->withNotify($notify);
    }

    public function updateMobilePayment(Request $request)
    {
        $this->validate($request, [
            'payment_method' => 'required',
            'payment_mobile' => 'required',
        ]);

        $user = Auth::guard('personal')->user();
        $compagnie = Compagnie::findOrFail($user->compagnie_id);

        $compagnie->payment_method = $request->payment_method;
        $compagnie->payment_mobile = $request->payment_mobile;
        $compagnie->payment_status = 0;
        //send sms <> default
        $compagnie->payment_code_confirm = 12345;
        $compagnie->save();

        $notify[] = ['success', 'Code OPT envoyé par SMS.'];
        return redirect()->route('personal.profile')->withNotify($notify);
    }

    public function mobilePaymentConfirm(Request $request)
    {
        $this->validate($request, [
            'code_confirm' => 'required|max:5|min:5',
        ]);

        $user = Auth::guard('personal')->user();
        $compagnie = Compagnie::findOrFail($user->compagnie_id);

        if ($compagnie->payment_code_confirm == $request->code_confirm)
        {

            $responseLogin =  $this->loginCinetPay();

            if ($responseLogin['message'] != 'OPERATION_SUCCES')
            {
                $notify[] = ['error', 'Erreur, Veuillez contact l\'administrateur.'];
                return redirect()->route('personal.profile')->withNotify($notify);
            }

            $token = $responseLogin['data']['token'];

            $responseContact = $this->storeContactCinetPay($token, $compagnie->payment_mobile, $compagnie->name, $compagnie->username, $compagnie->email);

            if ($responseContact['message'] != 'OPERATION_SUCCES')
            {
                $notify[] = ['error', 'Erreur, Numéro de téléphone invalide. Veuillez contact l\'administrateur.'];
                return redirect()->route('personal.profile')->withNotify($notify);
            }

            //$sendResponse = $this->transferPaymentCinetPay($token, $user->payment_mobile, $user->balance, 'http://127.0.0.1/notify', $user->id);

            $compagnie->payment_status = 1;
            $compagnie->save();

            $compagnieNotification = new CompagnieNotification();
            $compagnieNotification->personal_id = $user->id;
            $compagnieNotification->compagnie_id = $compagnie->id;
            $compagnieNotification->title = "Numéro pour le paiment par mobile money modifié avec succès par le personel $user->name";
            $compagnieNotification->click_url = urlPath('compagnie.personal.detail', $user->id);
            $compagnieNotification->save();


            $notify[] = ['success', 'Numéro de transaction validé.'];
            return redirect()->route('personal.profile')->withNotify($notify);
        }

        $notify[] = ['error', 'Code OPT Incorrect.'];
        return redirect()->route('personal.profile')->withNotify($notify);
    }


}
