<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class checkapistatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Authorization');
        $user = User::where('api-key',$key)->first();
        if ($user) {
            return $next($request);
        }
      
            $ret['status'] = 'error';
            $ret['message'] = 'Unauthorized user';
            return response()->json($ret);
    }
}
