<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SocialiteLogin;
use Exception;
use Google\Client as Google_Client;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class SocialiteLoginController extends Controller
{
    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }
    
    public function handleProviderCallback()
    {
        $socialiteUser = Socialite::driver('google')->user();
        $user = User::where('email',$socialiteUser->getEmail())->first();
        if (!$user) {
            $user = User::create([
                'name' => $socialiteUser->getName(),
                'email' => $socialiteUser->getEmail(),
                'password' => Hash::make(rand(1,10000)),
                'lastSeen' => date('Y-m-d H:i:s'),
                'role_as' => 'customer',
            ]);
        }
        $user->markEmailAsVerified();
        SocialiteLogin::firstOrCreate(
            [
                'user_id' => $user->id,
                'provider' => 'google',
            ],
            [
                'provider_id' => $socialiteUser->getId()
            ]
        );

        auth()->login($user);

        return redirect(route('login'));
    }

    //API
    public function api_google_login(Request $request)
    {
        
        $request->validate([
            'access_token' => 'required',
        ]);

        $socialiteUser = null;
        try {
            $accessToken = $request->get('access_token');
            $socialiteUser = Socialite::driver('google')->userFromToken($accessToken);

        } catch (Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ]);
        }

        $user = User::where('email',$socialiteUser->getEmail())->first();

        if (!$user) {
            $user = User::create([
                'name' => $socialiteUser->getName(),
                'email' => $socialiteUser->getEmail(),
                'password' => Hash::make(rand(1,10000)),
                'lastSeen' => date('Y-m-d H:i:s'),
                'role_as' => 'customer',
            ]);
            $user->markEmailAsVerified();

            SocialiteLogin::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'provider' => 'google',
                ],
                [
                    'provider_id' => $socialiteUser->getId()
                ]
            );

        }
        auth()->login($user);
         if (auth()->check()) {
            return response()->json([
                'token' => $user->createToken('auth_token')->plainTextToken,
                'role' => $user->role_as
            ]);
        } else {
            return $this->error(
                message: 'Failed to Login try again',
                code: 401
            );
        }    
      
 

    }

    public function one_tap_google(Request $request)
    {
 
        if ($_COOKIE['g_csrf_token'] !== $request->input('g_csrf_token')) {
            // Invalid CSRF token
            return back();
        }
       
        $idToken = $request->input('credential'); 
            
        $client = new Google_Client([
            'client_id' => config('services.google.client_id')
        ]);
        
        $payload = $client->verifyIdToken($idToken);
        
        if (!$payload) {
            // Invalid ID token
            return back();
        }
       
        $user = User::where('email',$payload['email'])->first();
        if (!$user) {
            $user = User::create([
                'name' => $payload['name'],
                'email' => $payload['email'],
                'password' => Hash::make(rand(1,10000)),
                'lastSeen' => date('Y-m-d H:i:s'),
                'role_as' => 'customer',
            ]);
        }
        $user->markEmailAsVerified();
        SocialiteLogin::firstOrCreate(
            [
                'user_id' => $user->id,
                'provider' => 'google',
            ],
            [
                'provider_id' => '0'
            ]
        );

        auth()->login($user);
    
        return redirect(route('login'));
        
        
    }
}
