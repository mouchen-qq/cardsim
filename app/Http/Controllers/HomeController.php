<?php

namespace App\Http\Controllers;

use App\Models\Pages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class HomeController extends Controller
{

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
  
        return view('home');

    }

    public function site_pages(String $slug)
    {
       $page = Pages::where('slug',$slug)->where('status','active')->first();
       if ($page) {
            return view('public.pages',compact('page'));
       }
       return abort(404);
    }

    public function user_delete_cockies(Request $request){
        Cookie::queue(Cookie::forget('rember_me_email')); 
    }


}
