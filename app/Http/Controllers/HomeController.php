<?php

namespace App\Http\Controllers;

use App\Models\AuthLog;
use App\Models\Pages;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class HomeController extends Controller
{

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
  
        return view('home');

    }

    public function site_pages(String $slug)
    {
       $page = Pages::where('slug',$slug)->where('status','active')->first();
       if ($page) {
            return view('public.pages',compact('page'));
       }
       return abort(404);
    }

    public function user_delete_cockies(Request $request){
        Cookie::queue(Cookie::forget('rember_me_email')); 
    }

    public function ajax_login_by_biometric(Request $request)
    {

        $request->validate([
            'rawId' => 'required',
            'email' => 'required',
        ]);

        $user = User::where('webauthn_id',$request->rawId)->where('email',$request->email)->first();
        if ($user) {
            Auth::login($user);
            $request->session()->put('2fa_authenticated', true);
            AuthLog::create([
                'user_id' => Auth::id(),
                'ip_address' => get_user_ip(),
                'user_agent' => request()->userAgent(),
                'login_at' => now(),
            ]);

            Cookie::queue('rember_me_email', Auth::user()->email, 525600);
    
            return response()->json([
                'status' => true
            ]);

        }

        return response()->json([
            'status' => false
        ]);

    } 
}
