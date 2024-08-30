<?php

namespace App\Http\Controllers;

use App\Models\Pages;
use Illuminate\Http\Request;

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



}
