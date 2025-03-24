<?php

namespace App\Http\Controllers\api;

use App\Enums\Role;
use App\Models\AuthLog;
use App\Models\Service;
use App\Models\User;
use App\Models\UsersLogs;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class UserController extends Controller
{ 
    public function register(Request $request,User $user){

        $request->validate([
            'name'    => 'required|min:3|max:30|unique:users,name',
            'email'    => 'required|email|unique:users,email',
            'phone' => 'required|numeric',
            'password' => 'required|min:8',
        ]);

        $user = $user->create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'lastSeen' => date('Y-m-d H:i:s'),
            'role_as' => 'customer',
        ]);

        if ($user) {
            $user->markEmailAsVerified();
            AuthLog::create([
                'user_id' => $user->id,
                'ip_address' => get_user_ip(),
                'user_agent' => request()->userAgent(),
                'login_at' => now(),
            ]);

            return response()->json([
                'token' => $user->createToken('auth_token')->plainTextToken,
                'role' => $user->role_as
            ]);
        }

        return response()->json(['message' => 'Something is wrong!'] , 400);

    }

    public function access(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);
        
        $user = User::where('email', $request->email)->where('status','active')
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'No authenticated user'], 401);
        }

        return response()->json([
            'token' => $user->createToken('auth_token')->plainTextToken,
            'role' => $user->role_as
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        $data = [
            'id' => $user->id,
            'name' => $user->name, 
            'email' => $user->email,
            'phone' => $user->phone,
            'balance' => $user->balance,
            'dist_profit' => num_s($user->dist_profit),
            'image' => $user->image_url,
            'email_2fa' => $user->email_auth == 'on' ? true : false,
            'google_2fa' => $user->googlefactor == 1 ? true : false,
            'dist_custom_earning' => $user->earningSystem == 'on' ? true : false,
            'is_active' => $user->status,
            'level' => [
                'name' => user_level()['current']->name ?? '',
                'my_score' => auth()->user()->level_score ?? '',
                'image' => user_level()['current']->image_url ?? '',
                'target' => user_level()['current']->target ?? '',
                'safe_target' => user_level()['current']->low_target ?? '',
                'next_level_name' => user_level()['next']->name ?? '',
                'next_level_image' => user_level()['next']->image_url ?? '',
            ],
            'created_at' => $user->created_at->format('Y-m-d'),
        ];

        return response()->json($data);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        
        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }

    public function forgetPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not Found'], 401);
        }
        
        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );
        } catch (\Throwable $th) {
            $status = null;
        }

        if ($status == Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'Password reset link sent to your email.']);
        }else{
            return response()->json(['message' => 'Unable to send password reset link. Please try again.'], 400);
        }
       
    }
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::where('email', $request->email)->first();

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
     
                $user->save();
     
            }
        );
     
        return $status === Password::PASSWORD_RESET
                    ? response()->json(['message' => 'Password has been reset.'])
                    : response()->json(['message' => 'Unable to reset password.'], 400);
    }

    public function users(Request $request){//only customers and providers

        $users = User::query();

        $role = $request->type;
        if ($role) {
            $users->role(Role::PROVIDER);
        }

        $city = $request->city;
        if ($city) {
            $users->where('city_id',$city);
        }
        
        $region = $request->region;
        if ($region) {
            $users->where('region_id',$region);
        }

        $users = $users->where('active', true)->paginate(10);

        $data = $users->map(function ($user) {

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'business_name' => $user->business_name,
                'description' => $user->description,
                'adress' => $user->adress,
                'city' => $user->city_id,
                'region' => $user->region_id
            ];
        });
       
        return response()->json($data);
    }

    
    public function user_logs(Request $request){
        $user = $request->user();

        $userLogs = UsersLogs::where('user_id',$user->id)->latest()->paginate(13);
        

        $data = $userLogs->map(function ($transaction) {

            return [
                'id' => $transaction->id,
                'action_id' => $transaction->action_id,
                'action' => __($transaction->action),
                'amount' => $transaction->amount,
                'prev_balance' => $transaction->prev_balance,
                'new_balance' => $transaction->new_balance,
            ];
    });
   
        return [
            'status' => $userLogs->total() > 0 ? true : false,
            'total' => $userLogs->total(),
            'data' => $data,
            'current_page' => $userLogs->currentPage(),
            'last_page' => $userLogs->lastPage(),
            'per_page' => $userLogs->perPage(),
            'from' => $userLogs->firstItem(),
            'to' => $userLogs->lastItem(),
        ];
        
    }

    public function distributors(Request $request){

        $dists = User::where('role_as','distributor')->where('enable_list','on')->latest()->get();

        $data = $dists->map(function ($dist) {

            return [
                'id' => $dist->id,
                'name' => $dist->name,
                'whatsapp' => 'https://wa.me/'.$dist->phone,
                'image' => $dist->image_url,
            ];
        });
        if (count($data) > 0) {
            return response()->json([
                'status' => true,
                'data' => $data
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'no dist found' 
            ]);
        }
        
    }

    public function softDelete(Request $request)
    {
        $user = $request->user();

        $user->update([
            'status' => 'inactive'
        ]);

        $user->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الحساب وتسجيل الخروج'
        ]);
    }

    public function notifications(Request $request)
    {
        $user = $request->user();

        $perPage = $request->perPage ?? 10;

       return $user->Notifications()->latest()->paginate($perPage);
    }

    public function submitGoogleVerify(Request $request)
    {
        $user = $request->user();
        
        $clientIp = $this->getIp();

        $request->validate([
            'insert_code' => 'required|string',
        ]);

        $google2fa = app('pragmarx.google2fa');

        $valid = $google2fa->verifyKey($user->google2fa_secret, $request->insert_code);

        if ($valid) {
            $request->session()->put('2fa_authenticated', true);

            AuthLog::create([
                'user_id' => $user->id,
                'ip_address' => $clientIp,
                'user_agent' => 'from api',
                'login_at' => now(),
            ]);

            
            return response()->json([
                'status' => true,
                'message' => 'تم تسجيل الرمز بنجاح'
            ]);

        } else {
            return response()->json([
                'status' => false,
                'message' => 'يرجى إدخال رمز صحيح'
            ], 422);
        }
    }

    public function enable2FASecret(Request $request)
    {
        $request->validate([
            'google2fa_secret' => 'required|string',
            'insert_code' => 'required|string'
        ]);

        $user = $request->user();

        $google2fa = app('pragmarx.google2fa');
        
        $valid = $google2fa->verifyKey($request->google2fa_secret, $request->insert_code);
        
        if ($valid) {

            $user->update([
                'googlefactor' => '1',
                'google2fa_secret' => $request->google2fa_secret,
            ]);

            $request->session()->put('2fa_authenticated', true);    
            $clientIp = $this->getIp();
            AuthLog::create([
                'user_id' => $user->id,
                'ip_address' => $clientIp,
                'user_agent' => 'from api',
                'login_at' => now(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'تم تفعيل المصادقة عبر جوجل'
            ]);

        } else {
            return response()->json([
                'status' => true,
                'message' => 'يرجى إدخال رمز صحيح'
            ], 422);
        }

    }

    public function updateDeviceToken(Request $request) {

        $request->validate([
            'device_token' => 'required|string'
        ]);
    
        $user = $request->user();

        $user->update([
            'device_token' => $request->device_token
        ]);
    
        return response()->json([
            'status' => true,
            'message' => 'تم تحديت رمز المستخدم'
        ]);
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

    public function updateUserInfo(Request $request)
    {
        $request->validate([
            'phone' => 'required',
        ]);

        $user = $request->user();

        $user->update([
            'phone' => $request->phone,
            'google_2fa' => $request->google_2fa == false ? 0 : $user->googlefactor,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'تم تحديت بيانات المستخدم'
        ]);

    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);
        
        $user = $request->user();

        if(!Hash::check($request->old_password, $user->password)){
            return response()->json(
                [
                    'message' => __('Old password does not match'),
                    'message_ar' => 'كلمة السر غير متطابقة',
                    'success' => false
                ],
                400
            );
        }

        $user->update([
            'password' => Hash::make($request->new_password),    
            'remember_token' => null
        ]);

        $user->tokens()->delete();
        
        return response()->json([
            'message' => 'User info updated',
            'success' => true,
            'message_ar' => 'تم تحديت كلمة السر',
        ]);

    }
}
