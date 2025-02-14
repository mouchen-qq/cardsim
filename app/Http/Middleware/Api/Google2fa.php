<?php

namespace App\Http\Middleware\Api;

use Closure;
use Session;
use App\Models\AuthLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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

        $clientIp = $this->getIp();

        Log::info($clientIp);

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
    
    public function getIp(){
        foreach (array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR') as $key){
            if (array_key_exists($key, $_SERVER) === true){
                foreach (explode(',', $_SERVER[$key]) as $ip){
                    $ip = trim($ip); 
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false){
                        return $ip;
                    }
                }
            }
        }
        return request()->ip(); 
    }
  
    
}
 