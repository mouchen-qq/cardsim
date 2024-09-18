<?php

namespace App\Http\Controllers\api;

use App\Models\Company;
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
        ];

        return response()->json($data);

    }

}
