<?php

namespace App\Http\Controllers\Auth;

use App\Models\AuthLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Cookie;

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

    use AuthenticatesUsers {
        logout as performLogout;
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    //protected $redirectTo = RouteServiceProvider::HOME;
    protected function authenticated()
    {
        if (Auth::user()->email_auth == 'on') {
            $checkip = AuthLog::where('user_id',Auth::id())->where('ip_address',get_user_ip())->first();
            if (is_null($checkip)) {
                generateCode();
                return redirect()->route('2fa.index');
            }
        }

        AuthLog::create([
            'user_id' => Auth::id(),
            'ip_address' => get_user_ip(),
            'user_agent' => request()->userAgent(),
            'login_at' => now(),
        ]);

        Cookie::queue('rember_me_email', Auth::user()->email, 525600);

        if(Auth::user()->role_as == 'superadmin' || Auth::user()->role_as == 'admin') 
        {
            return redirect('/admin');
        }
        return redirect('/panel');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */ 
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function logout(Request $request)
    {
        $this->performLogout($request);
        return redirect('/login');
    }

}
