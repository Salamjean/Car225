<?php

namespace App\Http\Controllers\Compagnie;

use App\Http\Controllers\Controller;
use App\Http\Requests\PersonalRequest;
use App\Models\AdminNotification;
use App\Models\Compagnie;
use App\Models\CompagnieBank;
use App\Models\CompagnieNotification;
use App\Models\Personal;
use App\Models\PersonalLogin;
use App\Models\PersonalNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ManagePersonalController extends Controller
{
    public function show($id)
    {

        $personal = Personal::find($id);
        $pageTitle = "Détails sur $personal->name";
        return view('compagnie.personal.details', compact('personal', 'pageTitle'));

    }

    public function list()
    {

        $pageTitle = 'Liste du personnels';
        $emptyMessage = 'Liste vide';
        $personals = Personal::where('compagnie_id', Auth::guard('compagnie')->user()->id)->orderByDESC('created_at')->get();

        return view('compagnie.personal.list', compact('personals', 'pageTitle', 'emptyMessage'));

    }

    public function connexion()
    {

        $pageTitle = 'Dernières connexion du personels';
        $emptyMessage = 'Liste vide';
        $logins = PersonalLogin::where('compagnie_id', Auth::guard('compagnie')->user()->id)->with('personal')->orderByDESC('created_at')->get();

        return view('compagnie.personal.connexion', compact('logins', 'pageTitle', 'emptyMessage'));

    }

    public function store(PersonalRequest $request)
    {

        $request->validated();

        if ($request->role_as != 'accounting' && $request->role_as != 'cashier' && $request->role_as != 'transport')
        {
            $notify[] = ['error', 'Selection invalide!'];
            return back()->withNotify($notify);
        }

        $personal = new Personal();
        $personal->name = $request->name;
        $personal->email = $request->email;
        $personal->username = $request->username;
        $personal->compagnie_id = Auth::guard('compagnie')->user()->id;
        $personal->role_as = $request->role_as;
        $personal->mobile = $request->mobile;
        $personal->status = 1;
        $personal->password = Hash::make($request->password);
        $personal->save();

        $notify[] = ['success', 'Votre personel a été ajouté avec succès.'];
        return back()->withNotify($notify);
    }

    public function edit($id)
    {
        $personal = Personal::find($id);

        if (!$personal)
        {
            $notify[] = ['error', 'Personnel introuvable!'];
            return back()->withNotify($notify);
        }

        return view('compagnie.personal.edit', compact('personal'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'mobile' => 'required|',
            'role_as' => 'required',
        ]);

        if ($request->role_as != 'accounting' && $request->role_as != 'cashier' && $request->role_as != 'transport')
        {
            $notify[] = ['error', 'Selection invalide!'];
            return back()->withNotify($notify);
        }

        $personal = Personal::find($id);

        if (!$personal)
        {
            $notify[] = ['error', 'Personnel introuvable!'];
            return back()->withNotify($notify);
        }

        if ($request->hasFile('image')) {
            try {
                $old = $personal->image ?: null;
                $personal->image = uploadImage($request->image, imagePath()['personal']['personal']['path'], imagePath()['personal']['personal']['size'], $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Image could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }

        $personal->name = $request->name;
        $personal->mobile = $request->mobile;
        $personal->role_as = $request->role_as;
        $personal->status = $request->status ? 1 : 0;
        $personal->save();

        $notify[] = ['success', 'Données du personnel modifié avec succès.'];
        return back()->withNotify($notify);
    }

    public function status(Request $request)
    {
        $personal = Personal::find($request->id);

        if (!$personal)
        {
            $notify[] = ['error', 'Personnel introuvable!'];
            return back()->withNotify($notify);
        }

        if ($personal->status == 1)
        {
            $personal->status = 0;
            $personal->save();

            $notify[] = ['success', 'Personnel active!'];
            return back()->withNotify($notify);
        }

        $personal->status = 1;
        $personal->save();

        $notify[] = ['success', 'Personnel desac
        tivé!'];
        return back()->withNotify($notify);

    }

    public function passwordEdit($id)
    {
        $personal = Personal::find($id);

        $pageTitle = "Modification du mot de passe.";

        if (!$personal)
        {
            $notify[] = ['error', 'Personnel introuvable!'];
            return back()->withNotify($notify);
        }

        return view('compagnie.personal.password', compact('personal', 'pageTitle'));
    }

    public function password(Request $request, $id)
    {

        $request->validate(['password' => 'required', 'password_confirmation' => 'required']);

        if ($request->password_confirmation != $request->password)
        {
            $notify[] = ['error', 'Mot de passe de confirmation incorrect!'];
            return back()->withNotify($notify);
        }

        $personal = Personal::find($id);

        if (!$personal)
        {
            $notify[] = ['error', 'Personnel introuvable!'];
            return back()->withNotify($notify);
        }

        $personal->password = Hash::make($request->password);
        $personal->save();

        $notify[] = ['success', 'Mot de passe du personnel modfié avec succes!'];
        return back()->withNotify($notify);
    }

    public function confirmRib($id)
    {
        $pageTitle = 'Confirmation du RIB';


        $bank = CompagnieBank::findOrFail($id);

        $personal = Personal::findOrFail($bank->personal_id);


        return view('compagnie.personal.rib_confirm', compact('pageTitle',  'personal', 'bank'));
    }

    public function submitRib($data)
    {
        $array = explode(' ', $data);
        $response = $array[0];
        $id = $array[1];

        $bank = CompagnieBank::findOrFail($id);

        $response == "yes" ?  $bank->status = 0 : $bank->status = 4;
        $response == "yes" ?  $msg = "RIB confirmé par le Super." :  $msg = "RIB rejété par le Super";

        $personalNotification = new PersonalNotification();
        $personalNotification->personal_id = $bank->personal_id;
        $personalNotification->title = $msg;
        $personalNotification->click_url = urlPath('personal.notifications');
        $personalNotification->save();

        $adminNotification = new AdminNotification();
        $adminNotification->compagnie_id = $bank->compagnie_id;
        $adminNotification->compagnie_bank_id = $bank->id;
        $adminNotification->title = 'Demande de confirmation du RIB';
        $adminNotification->click_url = urlPath('admin.compagnie.rib.confirm',$bank->id);
        $adminNotification->save();

        $bank->save();

        $notify[] = ['success', 'RIB envoyé chez l\'admin sur site pour verification.'];
        return redirect()->route('compagnie.personal.list')->withNotify($notify);
    }
}
