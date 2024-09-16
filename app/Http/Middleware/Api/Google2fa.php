<?php

namespace App\Http\Middleware\Api;

use Closure;
use Session;
use App\Models\AuthLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Google2fa
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        $user = $request->user();

        $clientIp = $request->header('X-Client-IP');

        if (Auth::user()->googlefactor == 1 && $clientIp) {

            $checkip = AuthLog::where('user_id', $user->id)->where('ip_address', $clientIp)->first();

            if (!$request->session()->has('2fa_authenticated') || is_null($checkip)) {

                return response()->json(['message' => 'Google 2-Step Verification required'], 403);
                
            }

        }

        return $next($request);
    }
    
  
  
}
