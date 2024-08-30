<?php

namespace App\Http\Controllers\Auth;

use Closure;
use App\Models\User;
use App\Helpers\SimpleCaptcha;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\Session;
class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
 
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
  
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
    
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:30','min:3','unique:users,name'],
            'email' => ['required', 'string', 'email', 'max:50', 'unique:users,email'],
            'phone' => ['required', 'numeric'],
            'adress' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'simple_captcha' => [
                function (string $attribute, mixed $value, Closure $fail){
                    if ($value != SimpleCaptcha::getAnswer()) {
                        $fail('إجابة سؤال التحقق غير صحيحة');
                    }
                },
            ],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'adress' => $data['adress'],
            'password' => Hash::make($data['password']),
            'lastSeen' => date('Y-m-d H:i:s'),
            'role_as' => 'customer',
        ]);
    }
}
