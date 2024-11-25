<?php

namespace App\Http\Controllers\api;

use App\Models\Company;
use App\Models\Levels;
use App\Models\Pages;
use App\Models\Slider;
use App\Models\TextSlider;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingController extends Controller
{ 
    public function index(Request $request){

        $data = [
            'site_title' => get_setting('website_title'),
            'site_desc' => get_setting('website_descr'),
            'currency' => get_setting('website_currency'),
            'logo' => asset('assets/images/'.get_setting('logo')),
            'dark_mode_logo' => asset('assets/images/'.get_setting('darklogo')),
            'enable_categories' => get_setting('enable_categories') == 'active' ? true : false,
            'website_color' => get_setting('website_color'),
            'min_withdrawal_profits' => get_setting('min_withdrawals'),
            'min_value_purchase_voucher' => get_setting('min_voucher_amount'),
            'whatsapp_number' => get_setting('whatsapp_number'),
            'telegram_number' => get_setting('telegram_number'),
            'enable_sign_in' => get_setting('enable_sign_in') == 'active' ? true : false,
            'enable_google_sign_in' => get_setting('enable_google_sign_in') == 'active' ? true : false,
            'images_slider' => Slider::where('status', 'active')
                ->orderBy('orderby')
                ->select('id', 'image')
                ->get(),
            'texts_slider' => TextSlider::orderby('orderby')->select('id','content')->get(),
            'custom_menu' => Pages::where('status','active')->select('id','title','slug')->get(),
        ];

        return response()->json($data);

    }
    public function levels_info(Request $request){


        $levels = Levels::all();


        $data = $levels->map(function ($level) {

                return [
                    'id' => $level->id,
                    'name' => $level->name,
                    'target' => $level->target,
                    'safe_target' => $level->low_target,
                    'discount' => $level->text,
                    'image' => $level->image_url,
                ];
   
        });

        return response()->json($data);

    }

    public function get_page(String $slug)
    {
       $page = Pages::where('slug',$slug)->where('status','active')->first();
       
        if ($page) {
            return response()->json([
                'status' => true,
                'data' => [
                    'title' => $page->title,
                    'slug' => $page->slug,
                    'description' => $page->description
                ]
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'page not found'
        ]);
    }


} 
