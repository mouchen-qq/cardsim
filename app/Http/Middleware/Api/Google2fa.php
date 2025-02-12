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

        if (empty($clientIp)) {
            return response()->json([
                'status' => false,
                'message' => 'make X-Client-IP on the header'
            ], 422);
        }

        if ($user->googlefactor == 1) {

            $checkip = AuthLog::where('user_id', $user->id)->where('ip_address', $clientIp)->first();

            if (!$request->session()->has('2fa_authenticated') || is_null($checkip)) {

                return response()->json([
                    'status' => false,
                    'message' => 'google-verification-required',
                    'code' => 'google-verification-required'
                ], 403);
                
            }

        }
        

        return $next($request);
    }
    
  
  
}
 