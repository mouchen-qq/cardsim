<?php

namespace App\Http\Controllers\user;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function distributors()
    {
        $dist = User::where('role_as','distributor')->where('enable_list','on')->latest()->get();
        return view('user.dists',compact('dist'));
    }
}
