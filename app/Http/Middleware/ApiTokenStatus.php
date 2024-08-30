<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Authorization');
        $user = User::where('api_key',$key)->where('enable_api','on')->first();
        if ($user && !empty($key)) {
            $request->merge(['user' => $user]);
            return $next($request);
        }
        $ret['status'] = 'error';
        $ret['message'] = 'Api Token is required!';
        return response()->json($ret);
    }
}
