<?php

namespace App\Http\Controllers\Personal\Auth;

use App\Http\Controllers\Controller;
use App\Models\PersonalLogin;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    public $redirectTo = 'personal';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('personal.guest')->except('logout');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */

    public function showLoginForm()
    {
        $pageTitle = "Personnel";
        return view('personal.auth.login', compact('pageTitle'));
    }

    /**$
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard('personal');
    }

    public function username()
    {
        return 'username';
    }

    public function login(Request $request)
    {

        $this->validateLogin($request);

        if(isset($request->captcha)){
            if(!captchaVerify($request->captcha, $request->captcha_secret)){
                $notify[] = ['error',"Invalid captcha"];
                return back()->withNotify($notify)->withInput();
            }
        }

        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        if (Auth::guard('personal')->attempt($request->except('_token')))
        {
            $this->authenticatedd(Auth::guard('personal')->user());
            return $this->sendLoginResponse($request);
        }
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }


    public function logout(Request $request)
    {
        $this->guard('personal')->logout();
        $request->session()->invalidate();
        return $this->loggedOut($request) ?: redirect('/personal');
    }

    public function authenticatedd($user)
    {
        if ($user->status == '0') {
            $this->guard()->logout();
            $notify[] = ['error','Votre compte a été désactivé.'];
            return redirect()->route('personal.login')->withNotify($notify);
        }

        $user = auth()->guard('personal')->user();

        $ip = $_SERVER["REMOTE_ADDR"];
        $userLogin = new PersonalLogin();
        $info = json_decode(json_encode(getIpInfo()), true);
        $userLogin->longitude =  @implode(',',$info['long']);
        $userLogin->latitude =  @implode(',',$info['lat']);
        $userLogin->city =  @implode(',',$info['city']);
        $userLogin->country_code = @implode(',',$info['code']);
        $userLogin->country =  @implode(',', $info['country']);
        $userAgent = osBrowser();
        $userLogin->personal_id = $user->id;
        $userLogin->compagnie_id = $user->compagnie_id;
        $userLogin->personal_ip =  $ip;
        $userLogin->browser = @$userAgent['browser'];
        $userLogin->os = @$userAgent['os_platform'];
        $userLogin->save();

    }

    public function resetPassword()
    {
        $pageTitle = 'Account Recovery';
        return view('personal.auth.passwords.reset', compact('pageTitle'));
    }
}
