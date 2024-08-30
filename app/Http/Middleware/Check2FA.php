<?php

namespace App\Http\Middleware;

use Closure;
use Session;
use App\Models\AuthLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Check2FA
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        if (Auth::user()->email_auth == 'on') {
            $checkip = AuthLog::where('user_id',Auth::id())->where('ip_address',get_user_ip())->first();
            if (is_null($checkip)) {
                //generateCode();
                return redirect()->route('2fa.index');
            }
            
        }
        return $next($request);
    }
    
}
