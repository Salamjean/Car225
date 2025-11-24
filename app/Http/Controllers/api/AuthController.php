<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Companion;
use App\Models\Passenger;
use App\Models\PasswordReset;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{



    public function register(Request $request)
    {

        try {
            $request->validate([
                'civility' => 'required|in:M,Mme,Mx',
                'birth_date' => 'required|date',
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'mobile' => 'required|string|unique:users,mobile',
                'username' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'person_sos' => 'required|string',
                'mobile_person_sos' => 'required|string|min:10|max:10',
                'password' => 'required|string|confirmed|min:4',
            ], []);

            $user = new User();
            $user->civility = $request->civility;
            $user->birth_date = $request->birth_date;
            $user->firstname = $request->first_name;
            $user->lastname = $request->last_name;
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->username = $request->username;
            $user->person_sos = $request->person_sos;
            $user->mobile_person_sos = $request->mobile_person_sos;
            $user->password = bcrypt($request->password);
            $user->save();

            $adminNotification = new AdminNotification();
            $adminNotification->user_id = $user->id;
            $adminNotification->title = 'Nouveau compte utilisateur inscrit';
            $adminNotification->click_url = urlPath('admin.users.detail', $user->id);
            $adminNotification->save();

            //auth
            $attrsAuth['email'] = $user->email;
            $attrsAuth['password'] = $request->password;

            $companion = new Companion();
            $companion->user_id = $user->id;
            $companion->civility = $request->civility;
            $companion->birth_date = $request->birth_date;
            $companion->firstname =  $request->firstname;
            $companion->lastname =  $request->lastname;
            $companion->mobile =  $request->mobile;
            $companion->email = strtolower(trim($request->email));
            $companion->save();

            //view auth
            if (!Auth::attempt($attrsAuth)) {
                return response([
                    'message' => 'Code OTP incorret!'
                ], 403);
            }

            return response([
                'user' => $user,
                'token' => auth()->user()->createToken('secret')->plainTextToken,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(["status" => false, "message" => $th->getMessage()]);;;;
        }
    }

    //login
    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response([
                'message' => 'Inscrivez  vous...'
            ], 403);
        } else {
            if ($user->status == 0) {
                return response([
                    'message' => 'Votre compte a été désactivé...'
                ], 403);
            }
        }

        $attrs['email'] = $user->email;
        $attrs['password'] = $request->password;

        if (!Auth::attempt($attrs)) {
            return response([
                'message' => 'Adresse ou mot de passe incorect!'
            ], 403);
        }
        return response([
            'user' => $user,
            'token' => auth()->user()->createToken('secret')->plainTextToken,
        ], 200);
    }

    //deconnexion
    public function logout()
    {
        auth()->user()->tokens()->delete();
        return response([
            'message' => 'deconnexion...',
        ], 200);
    }

    //user after auth
    public function show()
    {
        return response([
            'user' => auth()->user(),
        ], 200);
    }

    //user update
    public function update(Request $request)
    {

        $user = auth()->user();


            $request->validate([
                'first_name' => 'required|min:3',
                'last_name' => 'required|min:3',
                'mobile' => 'required|min:2',
                'person_sos' => 'required|min:2',
                'mobile_person_sos' => 'required|min:2',
            ]);

            $user->firstname = $request->first_name;
            $user->lastname = $request->last_name;
            $user->mobile = $request->mobile;
            $user->person_sos = $request->person_sos;
            $user->mobile_person_sos = $request->mobile_person_sos;
            $user->save();

            $companion = Companion::where('user_id', $user->id)->where('alias', 'Moi-même')->first();

            if ($companion) {

                $companion->alias =  $request->firstname . ' ' .  $request->lastname;
                $companion->firstname =   $request->firstname;
                $companion->lastname =   $request->lastname;
                $companion->save();
            }

        return response([
            'message' => 'Données de ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . ' modifiée!',
        ], 200);
    }

    //user update
    public function password(Request $request)
    {

        $user = User::findOrFail(auth()->user()->id);

        if ($user) {
            $request->validate([
                'old_password' => 'required',
                'password' => 'required|min:5|confirmed',
            ]);

            if (!Hash::check($request->old_password, $user->password)) {
                return response([
                    'message' => "Ancien mot de passe incorrect!",
                ], 403);
            }

            $user->password = bcrypt($request->password);

            $user->save();
        } else {
            return response([
                'message' => "Echec!",
            ], 401);
        }

        return response([
            'message' => 'Mot de passe de ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . ' modifié!',
        ], 200);
    }

    public function reset(Request $request)
    {


        session()->put('fpass_email', $request->email);
        $request->validate($this->rules(), $this->validationErrorMessages());
        $reset = PasswordReset::where('token', $request->token)->orderBy('created_at', 'desc')->first();
        if (!$reset) {
            return response([
                'message' => 'Code de validation icorrect...'
            ], 403);
        }

        $user = User::where('email', $reset->email)->first();
        $user->password = bcrypt($request->password);
        $user->save();



        $userIpInfo = getIpInfo();
        $userBrowser = osBrowser();
        sendMail($user, 'PASS_RESET_DONE', [
            'operating_system' => @$userBrowser['os_platform'],
            'browser' => @$userBrowser['browser'],
            'ip' => @$userIpInfo['ip'],
            'time' => @$userIpInfo['time']
        ]);


        return response([
            'message' => 'Mot de passe modifié avec succès.'
        ], 200);
    }

    public function sendResetCodeEmail(Request $request)
    {
        if ($request->type == 'email') {
            $validationRule = [
                'value' => 'required|email'
            ];
            $validationMessage = [
                'value.required' => 'Email field is required',
                'value.email' => 'Email must be a valid email'
            ];
        } elseif ($request->type == 'username') {
            $validationRule = [
                'value' => 'required'
            ];
            $validationMessage = ['value.required' => 'Username field is required'];
        } else {
            return response([
                'message' => 'Selection invalide...'
            ], 403);
        }

        $request->validate($validationRule, $validationMessage);

        $user = User::where($request->type, $request->value)->first();

        if (!$user) {
            return response([
                'message' => 'Utilsateur non trouvé...'
            ], 403);
        }

        PasswordReset::where('email', $user->email)->delete();
        $code = verificationCode(6);
        $password = new PasswordReset();
        $password->email = $user->email;
        $password->token = $code;
        $password->created_at = \Carbon\Carbon::now();
        $password->save();

        $userIpInfo = getIpInfo();
        $userBrowserInfo = osBrowser();
        sendMail($user, 'PASS_RESET_CODE', [
            'code' => $code,
            'operating_system' => @$userBrowserInfo['os_platform'],
            'browser' => @$userBrowserInfo['browser'],
            'ip' => @$userIpInfo['ip'],
            'time' => @$userIpInfo['time']
        ]);

        $email = $user->email;
        session()->put('pass_res_mail', $email);

        return response([
            'message' => 'Mot de passe reintialisé avec succès...'
        ], 200);
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'email' => 'required'
        ]);
        $code =  str_replace(' ', '', $request->code);

        if (PasswordReset::where('token', $code)->where('email', $request->email)->count() != 1) {
            return response([
                'message' => 'Token invalide...'
            ], 403);
        }

        session()->flash('fpass_email', $request->email);
        return response([
            'message' => 'Mot de passe modifié avec succès...'
        ], 403);
    }

    public function tickets()
    {

        $user = auth()->user();

        $tickets = Passenger::with(['trip.vehicle', 'trip.startFrom', 'trip.endTo', 'trip.schedule', 'pickup', 'drop'])
        ->where('user_id', auth()->user()->id)
            ->with('trip')
            ->orderBy('id', 'desc')
            ->get();

        foreach ($tickets as $key => $ticket)
            $ticket->qrCode = "$ticket->reference - $ticket->first_name $ticket->last_name \n $ticket->mobile";

        return response([
            'status' => 'success',
            'data' => [
                'tickets' => $tickets,
                'user' => $user,
            ]
        ], 200);
    }

    public function notifications()
    {

        $notifications = UserNotification::where('user_id', auth()->user()->id)
            ->orderBy('id', 'desc')
            ->get();

        return response([
            'status' => 'success',
            'notifications' => $notifications
        ], 200);
    }
}
