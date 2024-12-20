<?php
  
namespace App\Http\Controllers;

use Session;  
use Illuminate\Http\Request;
use App\Models\UserCode;
use App\Models\AuthLog;
use Illuminate\Support\Facades\Auth;
use Mail;
use App\Mail\SendCodeMail;
use App\Models\User;

class TwoFAController extends Controller
{
   
   public function index()
    {
        if (Auth::user()->email_auth == 'on') {
            $checkip = AuthLog::where('user_id',Auth::id())->where('ip_address',get_user_ip())->first();
            if ($checkip) {
                return redirect('/login');
            }else{
                return view('public.twofa');
                
            }
        }else{
            return redirect('/login');
        }
    }
  
    public function store(Request $request)
    {
        $request->validate([
            'code'=>'required',
        ]);
  
        $find = UserCode::where('user_id', Auth::id())
                        ->where('code', $request->code)
                        ->where('updated_at', '>=', now()->subMinutes(2))
                        ->first();
  
        if (!is_null($find)) {
            AuthLog::create([
                'user_id' => Auth::id(),
                'ip_address' => get_user_ip(),
                'user_agent' => request()->userAgent(),
                'login_at' => now(),
            ]);
    
            if(Auth::user()->role_as == 'superadmin' || Auth::user()->role_as == 'admin') 
            {
                return redirect('/admin');
            }
            return redirect('/panel');
        }
  
        return back()->with('error', 'الرمز خاطئ او انتهت صلاحيته.');
    }
    
    public function resend()
    {
        generateCode();
  
        return back()->with('success', 'لقد أرسلنا لك رمزًا على بريدك الإلكتروني.');
    }
    public function googleTwo()
    {
        return view('auth.google2fa');
    }
    public function google2fastore(Request $request)
    {
        $user = Auth::user();
        
            $request->validate([
                'insert_code' => 'required|string',
            ]);
            $google2fa = app('pragmarx.google2fa');
            // Verify the 2FA code
            $valid = $google2fa->verifyKey($user->google2fa_secret, $request->insert_code);
            if ($valid) {
                $request->session()->put('2fa_authenticated', true);
                AuthLog::create([
                    'user_id' => Auth::id(),
                    'ip_address' => get_user_ip(),
                    'user_agent' => request()->userAgent(),
                    'login_at' => now(),
                ]);
                return redirect('/login');
            } else {
                return redirect()->back()->with(['error' => 'يرجى إدخال رمز صحيح']);
            }
    }
    public function ajax_google_check_by_biometric(Request $request)
    {
        $request->validate([
            'rawId' => 'required',
            'email' => 'required',
        ]);
        $user = User::where('webauthn_id',$request->rawId)->where('email',$request->email)->first();
        if ($user) {
            $request->session()->put('2fa_authenticated', true);
            AuthLog::create([
                'user_id' => Auth::id(),
                'ip_address' => get_user_ip(),
                'user_agent' => request()->userAgent(),
                'login_at' => now(),
            ]);

            return response()->json([
                'status' => true
            ]);

        }
        return response()->json([
            'status' => false
        ]);

    }

}