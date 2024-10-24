<?php

use App\Models\Orders;
use App\apis\xpcard;
use App\apis\roodcard;
use App\apis\mzg;
use App\Models\Settings;
use App\Models\UserCode;
use App\Models\Levels;
use App\Models\User;
use App\Models\Currency;
use App\Models\Vouchers;
use App\Models\UsersLogs;
use App\Mail\SendCodeMail;
use App\Models\Withdrawals;
use App\Models\Smmproviders;
use App\Models\A2zproviders;
use App\Models\Transactions;
use App\Exports\UsersExport;
use App\Models\ChargeBalance;
use App\Helpers\SimpleCaptcha;
use Illuminate\Support\Facades\DB;
use App\apis\smsnumbers\smsnumbers;
use App\Notifications\RejectedOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\apis\apiproviders\apiproviders;
use App\apis\a2zproviders\ApiA2zProviders;
use App\apis\foxegame;
use App\Models\CustomApis;
use App\Models\ProductLevels;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

if (!function_exists('num_s')) {
    function num_s($value = null)
    {
        //return bcdiv((float) $value, 1,2) ?? round($value,2);
        $checking = number_format($value,2);
        if ($checking > 0) {
            return bcdiv((float) $value,1,2);
        }else{
            return number_format($value,2);
        }
    }
 
}
if (!function_exists('get_balance')) {
    function get_balance()
    {   
        $user = Auth::user();
        return p_b_currency($user->balance);
    }

}
if (!function_exists('currency')) {
    function currency()
    {   
        $user = Auth::user();
        //return $user->becurrency->code ?? '$';
        return '$';
    }
 
}
if (!function_exists('get_all_currencies')) {
    function get_all_currencies()
    {   
        $currencies = Currency::latest()->get();
        return $currencies;
    }
 
}
if (!function_exists('p_b_currency')) {
    function p_b_currency($value)
    {   
        //$user = Auth::user();
        //$rate = $user->becurrency->exchange_rate ?? 1;
        //return  $value * $rate;
        return  $value;
    }
 
}
if (!function_exists('product_by_currency')) {
    function product_by_currency($value)
    {   
        $user = Auth::user();
        if ($user->currency != null && $user->becurrency->short != 'USD') {
            $rate = $user->becurrency->exchange_rate ?? 1;
            return  ($value * $rate) . $user->becurrency->code; 
        }
        return null;
    }
}
if (!function_exists('sale_price')) {
    function sale_price($value,$user)
    {   
        $levels = Levels::all(); 
        $priced = $value->userprice()->where('user_id',$user->id)->first();
        if($user->dist != null && $user->dist->earningSystem == "on"){
            $firstprice = $value->cost_price + ($value->cost_price * ($user->dist->earning_admin_value / 100)); //costprice of product + admin comission = ADMINCC
            $price = $firstprice + ($firstprice * ($user->earning_dist_value / 100)); // ADMINCC + (dist comission * ADMINCC)
        }elseif ($user->earningSystem == "on" && $user->role_as == 'distributor') {
            $price = $value->cost_price + ($value->cost_price * ($user->earning_admin_value / 100));
        }elseif(!empty($priced)){//
            $price = $priced->price;
        }elseif(count($levels) > 0){

            $level = $user->level; //find user level

            $ifHasFixedPrice = ProductLevels::where('level_id',$user->level_id)->where('product_id',$value->id)->first();//check if this product has fixed price on this level

            if (!empty($ifHasFixedPrice)) {
                $price = $ifHasFixedPrice->level_price;
            }elseif ($level->ratio > 0) {
                $ratio = $level->ratio / 100;
                $price = $value->cost_price + ($value->cost_price * $ratio);
            }
           
        }else{
            $price = $value->sale_price;
        }
        return $price;
    }
}

if (!function_exists('get_order_status')) {//user order page
    function get_order_status($status = null)
    {   
        $return = '';
        if ($status == 'pending') {
            $return = '<span class="w-2 h-2 bg-amber-500 rounded-full inline-block align-middle"> </span>
            <span class="text-xs font-semibold text-gray-800 dark:text-gray-200"> قيد الانتظار</span>';
        }elseif ($status == 'completed') {
            $return = '<span class="w-2 h-2 bg-green-600 rounded-full inline-block align-middle"> </span>
            <span class="text-xs font-semibold text-gray-800 dark:text-gray-200"> مكتمل</span>';
          
        }elseif ($status == 'reject') {
            $return = '<span class="w-2 h-2 bg-rose-500 rounded-full inline-block align-middle"> </span>
            <span class="text-xs font-semibold text-gray-800 dark:text-gray-200"> مرفوض</span>';
        }else{
            $return = '<span class="w-2 h-2 bg-sky-500 rounded-full inline-block align-middle"> </span>
            <span class="text-xs font-semibold text-gray-800 dark:text-gray-200"> قيد التنفيذ</span>';
        }
        
        return $return;
    }

}

if (!function_exists('order_confirm')) {
    function order_confirm($order = null,$reason = null)
    {   
        $user = $order->user;  
        if ($order->status == 'completed') {
            $msg = 'الطلب مكتمل مسبقا';

            $ret['msg'] = 'error';
    
            $ret['message'] = $msg;
        
            return response()->json($ret);
        }else{
            if ($order->status == 'reject') {
                $total_dolar = $order->total;
                if ($user->balance < $total_dolar) {
                    
                    $msg = 'لايوجد رصيد كافي عند المستخدم';
    
                    $ret['msg'] = 'error';
    
                    $ret['message'] = $msg;
                
                    return response()->json($ret);
    
                 }else{
                     $user->update([
                         'balance' => ($user->balance - $total_dolar),
                     ]);
                     $data = (object) [
                        'user_id' => $user->id,
                        'amount' => $total_dolar,
                        'prevbalnce' => $user->balance + $total_dolar,
                        'newbalance' => $user->balance,
                        'action_id' => $order->tracking,
                        'action' => 'complteRorder'
                    ];
                    create_user_log($data);
                 }
            }
            $order->update([
                'status' => 'completed',
                'notes' => $reason
            ]);
            

            if ($user->role_as == "customer" && $user->distributor != null) { 
                $dist = $user->dist;
                $dist->update([
                    'dist_profit' => $dist->dist_profit + $order->dist_profit,
                ]);
            }
            
            $user->update([
                'level_score' => $user->level_score + $order->total
            ]);
            
            $user->upgradeLevel();
            
            
            $msg = 'تم تأكيد الطلب';
    
            $ret['msg'] = 'success';
    
            $ret['message'] = $msg;
        
            return response()->json($ret);
        }
    }

}

if (!function_exists('order_reject')) {
    function order_reject($order = null,$reason = null)
    {   
        $user = $order->user;  
        if ($order->status == 'reject') {
            $msg = 'الطلب مرفوض مسبقا';

            $ret['msg'] = 'error';
    
            $ret['message'] = $msg;
        
            return response()->json($ret);

        }else{
            
            $total_dolar = $order->total;
            $prevBalance = $user->balance;

            $user->update([
                'balance' => ($user->balance + $total_dolar),
            ]);
            
            if ($order->status == 'completed') {
                $score = $user->level_score - $order->total;
                $user->update([
                    'level_score' => $score < 0 ? 0 : $score,
                ]);
            }

            if ($user->role_as == "customer" && $user->distributor != null && $order->status == 'completed') { 
                $dist = $user->dist;
                $dist->update([
                    'dist_profit' => ($dist->dist_profit - $order->dist_profit),
                ]);
            }

            $data = (object) [
                'user_id' => $user->id,
                'amount' => $total_dolar,
                'prevbalnce' => $prevBalance,
                'newbalance' => $user->balance,
                'action_id' => $order->tracking,
                'action' => 'rejectedorder'
            ];

            create_user_log($data);

            $order->user->notify(new RejectedOrder($order));

            $order->update([
                'status' => 'reject',
                'reject_reason' => $reason
            ]); 
           
            $msg = 'تم رفض الطلب';

            $ret['msg'] = 'success';

            $ret['message'] = $msg;
        
            return response()->json($ret);
        }
        
    }

}
if (!function_exists('random_string')) {
    function random_string($length = 4)
    {
        $count = 1;
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $result = '';
        for ($i = 0; $i < $length; $i++) {
            $result .= $characters[mt_rand(0, 34)];
        }
       

        return $result;
    }
}
if (!function_exists('generate_order_tracking')) {
    function generate_order_tracking()
    {
        $count = 1;
        $result = '';
        while($count != 2) {
            $result = random_string(8);
            $CheckThisTracking = Orders::where('tracking',$result)->get();
            if (count($CheckThisTracking) > 0) {
                $count = 1;
            }else {
                $count = 2;
            }
        }

        return $result;
    }
}
if (!function_exists('generate_invoice_tracking')) {
    function generate_invoice_tracking()
    {
        $count = 1;
        $result = '';
        while($count != 2) {
            $result = random_string(8);
            $CheckThisTracking = Transactions::where('tracking',$result)->get();
            if (count($CheckThisTracking) > 0) {
                $count = 1;
            }else {
                $count = 2;
            }
        }

        return $result;
    }
}
if (!function_exists('generate_charge_tracking')) {
    function generate_charge_tracking()
    {
        $count = 1;
        $result = '';
        while($count != 2) {
            $result = random_string(8);
            $CheckThisTracking = ChargeBalance::where('tracking',$result)->get();
            if (count($CheckThisTracking) > 0) {
                $count = 1;
            }else {
                $count = 2;
            }
        }

        return $result;
    }
}
if (!function_exists('generate_withdrawals_tracking')) {
    function generate_withdrawals_tracking()
    {
        $count = 1;
        $result = '';
        while($count != 2) {
            $result = random_string(8);
            $CheckThisTracking = Withdrawals::where('tracking',$result)->get();
            if (count($CheckThisTracking) > 0) {
                $count = 1;
            }else {
                $count = 2;
            }
        }

        return $result;
    }
}
if (!function_exists('generate_voucher')) {
    function generate_voucher()
    {
        $count = 1;
        $result = '';
        while($count != 2) {
            $result = random_string(4) . '-'. random_string(4) . '-'. random_string(4) . '-'. random_string(4);
            $CheckThisTracking = Vouchers::where('code',$result)->get();
            if (count($CheckThisTracking) > 0) {
                $count = 1;
            }else {
                $count = 2;
            }
        }

        return $result;
    }
}

if (!function_exists('create_user_log')) {
    function create_user_log($data)
    {
        UsersLogs::create([
            'user_id' => $data->user_id,
            'amount' => $data->amount,
            'prev_balance' => $data->prevbalnce,
            'new_balance' => $data->newbalance,
            'action_id' => $data->action_id,
            'action' => $data->action,

        ]);
    }
}

if (!function_exists('num_k_format')) {
    function num_k_format($num) {
        if($num>1000) {
                $x = round($num);
                $x_number_format = number_format($x);
                $x_array = explode(',', $x_number_format);
                $x_parts = array('k', 'm', 'b', 't');
                $x_count_parts = count($x_array) - 1;
                $x_display = $x;
                $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
                $x_display .= $x_parts[$x_count_parts - 1];

                return $x_display;

        }
        return round($num,3);
    }
}

if (!function_exists('get_setting')) {
    function get_setting($value) {
        $settings = new Settings();
        return $settings->value($value);
    }
}

if (!function_exists('get_user_notification')) {
    function get_user_notification() {
        $user = Auth::user();
        $notif  = $user->Notifications()->latest()->take(5)->get();
        return $notif;
    }
}
if (!function_exists('get_user_ip')) {
    function get_user_ip() {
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
}
if (!function_exists('generateCode')) {
    function generateCode() {
        $code = rand(1000, 9999);

          UserCode::updateOrCreate(
              [ 'user_id' => Auth::user()->id ],
              [ 'code' => $code ]
          );

          try {

              $details = [
                  'title' => 'المصادقة الثنائية',
                  'code' => $code
              ];

              Mail::to(Auth::user()->email)->send(new SendCodeMail($details));

          } catch (Exception $e) {
            Log::error('Failed to send email', ['error' => $e->getMessage()]);
          }
    }
}
if (!function_exists('greetings')) {
    function greetings() {
        
        $greetings = "";

        $time = date("H");

        $timezone = date("e");

        if ($time < "12") {
            $greetings = "صباح الخير";
        } else

        if ($time >= "12" && $time < "17") {
            $greetings = "مساء الخير";
        } else

        if ($time >= "17" && $time < "19") {
            $greetings = "مساء الخير";
        } else

        if ($time >= "19") {
            $greetings = "طاب مساؤك";
        }
        return $greetings;

    }
}
if (!function_exists('strlen_more')) {
    function strlen_more($string,$limit = 20)
    {
        $string = strip_tags($string);
        if (strlen($string) > $limit) {

            $stringCut = substr($string, 0, $limit);
            $endPoint = strrpos($stringCut, ' ');

            $string = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
            $string .= '...';
        }
        return $string;
    }
}


if (!function_exists('check_new_trans')) {
    function check_new_trans()
    {
        $data = Transactions::where('status','pending')->count();
       
        return $data;
    }
}
if (!function_exists('check_new_withdraw')) {
    function check_new_withdraw()
    {
        $data = Withdrawals::where('status','waiting')->count();
       
        return $data;
    }
}
if (!function_exists('get_earning_orders')) {
    function get_earning_orders($userid)
    {
        $sumorers = Orders::where('status','completed')
        ->WhereHas('user', function ($query) use ($userid) {
            $query->where('distributor', $userid);
        });
        return $sumorers;
    }
}
if (!function_exists('telegram_alert')) {
    function telegram_alert($order = null)
    {
        $status = "";
        if ($order->status == "processing") {
            $status = "قيد التنفيذ";
        }elseif ($order->status == "pending") {
            $status = "قيد الإنتظار";
        }elseif ($order->status == "completed") {
            $status = "مكتمل";
        }elseif ($order->status == "reject") {
            $status = "مرفوض";
        }
        $data = '';
        $data .= "-----------------------\n";
        $data .= "طلب جديد \n";
        $data .= "رقم الطلب #". $order->id ." \n";
        $data .= "الكمية ". $order->quantity ." \n";
        $data .= "المشتري ". $order->user->name ."\n";
        $data .= "المنتج ". $order->product->name ."\n";
        $data .= "الحالة ". $status ." \n";
        $data .= "الرصيد | قبل :". $order->prev_balance . ' - بعد :' . $order->new_balance ."\n";
        $data .= "بتاريخ ". $order->created_at ." \n";
        $data .= "-----------------------\n";


        $postData = array(
            'chat_id' => get_setting('telegram_id'),
            'text' => $data
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot".get_setting('telegram_token')."/sendMessage");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json"
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS , json_encode($postData));
        
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        //$response = json_decode($response, true)['status'] ?? '';//
        return $response;
    }
    if (!function_exists('user_level')) {
        function user_level()
        {
            $user = Auth::user();
            
            $level['current'] = Levels::where('id',$user->level_id)->first();
            $level['next'] = Levels::where('id','>',$user->level_id)->first() ?? 0;
            $sumOrders = $user->level_score;
            $currentTarget = $level['current']->target == 0 ? 1 : $level['current']->target;
            $level['progress'] = ($sumOrders / $currentTarget   ) * 100;
            $level['safetly'] = $level['current']->low_target > 0 ?  ($level['current']->low_target / $currentTarget) * 100 : 0;
            return $level;
        }
    }
    if (!function_exists('get_captcha')) {
        function get_captcha()
        {
            return SimpleCaptcha::getQuestion();
        }
    }
    if (!function_exists('get_invoice_status')) {//user invoice page
        function get_invoice_status($status = null)
        {   
            $return = '';
            if ($status == 'pending'){
                $return .= '<img class="w-7" src="'.asset('assets/images/icons/processing.png').'" alt="processing" title="قيد المعالجة">';
            }elseif ($status == 'completed'){
                $return .= '<img class="w-7" src="'.asset('assets/images/icons/completed.png').'" alt="completed" title="مكتملة">';
            }elseif ($status == 'reject'){
                $return .= '<img class="w-7" src="'.asset('assets/images/icons/cancel.png').'" alt="rejected" title="مرفوضة">';
            }
            
            return $return;
        }
    
    }
    if (!function_exists('users_statement')) {
        function users_statement(){
            
        Excel::store(new UsersExport, 'users.xlsx', 'public_statement');
        // Create CURL object
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot".get_setting('telegram_token')."/sendDocument?chat_id=".get_setting('telegram_id'));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);

        // Create CURLFile
        $url = public_path('users_statement/users.xlsx');
        $cFile = new \CURLFile($url);

        // Add CURLFile to CURL request
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            "document" => $cFile
        ]);

        // Call
        $result = curl_exec($ch);

        // Show result and close curl
       // var_dump($result);
        curl_close($ch);
            
        }
    }
    if (!function_exists('get_custom_api_data')) {
        function get_custom_api_data($token_name)
        {
            return CustomApis::where('name',$token_name)->where('status','active')->first();
        }
    }

    
    /*--------APIS---------*/
    /*------A2Z ---------*/
    if (!function_exists('a2zapi_products')) {
        function a2zapi_products($url = null,$token = null,$selected = null)
        {
            $api = new ApiA2zProviders($url,$token);
            $data = '';
          
            foreach ($api->products() as $products){
                $data .= '<option '. ($selected == $products->id ? 'selected' : '') .' data-price="'. $products->price .'" value="'.$products->id.'">'.$products->id . '-' .$products->name.'</option>';
            }
            return $data;
        }

    }
    if (!function_exists('a2zproviders_names')) {
        function a2zproviders_names()
        {
            $data = A2zproviders::pluck('name')->toArray();
            if (empty($data)) {
                return [];
            }
            return $data;
        }
    }
    if (!function_exists('get_a2z_provider')) {
        function get_a2z_provider($name)
        {
            $data = A2zproviders::where('name',$name)->first();
        
            return $data;
        }
    }
    /*------END A2Z ---------*/
    /*------ SMM PROVIDERS ------*/
    if (!function_exists('smmapi_products')) {
        function smmapi_products($url = null,$token = null,$selected = null)
        {
            $api = new apiproviders($url,$token);
            $data = '';
            foreach ($api->services() as $products){
                $data .= '<option '. ($selected == $products->service ? 'selected' : '') .' data-price="'. $products->rate .'" value="'.$products->service.'">'.$products->service . '-' .$products->name.'</option>';
            }
            return $data;
        }

    }

    if (!function_exists('providers_names')) {
        function providers_names()
        {
            $data = Smmproviders::pluck('name')->toArray();
            if (empty($data)) {
                return [];
            }
            return $data;
        }
    }
    if (!function_exists('get_api_provider')) {
        function get_api_provider($name)
        {
            $data = Smmproviders::where('name',$name)->first();
        
            return $data;
        }
    }
    /*------ END SMM PROVIDERS ------*/
    /*-------SMS NUMBERS APIS ------*/
    if (!function_exists('smsnumber_country')) {
        function smsnumber_country($url = null,$token = null,$selected = null)
        {
            $smscountry = smsnumbers::get_country($url, $token);
            $data = '';
            foreach ($smscountry as $country ){
                $data .= '<option '. ($selected == $country['id'] && $selected != null ? 'selected' : '') .' value="'.$country['id'].'">'.$country['eng'].'</option>';
            }
            return $data;
        }
    }
    
    if (!function_exists('smsnumber_services')) {
        function smsnumber_services($selected = null)
        {
            $smsservices = config('smsservices');
            $data = '';
            foreach ($smsservices as $key => $service ){
                $data .= '<option '. ($selected ==  $service && $selected != null ? 'selected' : '') .' value="'.$service.'">'.$key.'</option>';
            }
            return $data;
        }
    }
    /*-------SMS NUMBERS APIS ------*/

    /*----------- ROODCARD API ---*/
    if (!function_exists('roodcard_products')) {
        function roodcard_products($selected = null)
        {
            $roodcard = new roodcard();
        
            $data = '';
            foreach ($roodcard->getProducts() as $products ){
                $data .= '<option '. ($selected == $products['id'] ? 'selected' : '') .' data-price="'. $products['sale_price'] .'" value="'.$products['id'].'">'.$products['name'].'</option>';
            }
            return $data;
        }

    }
    if (!function_exists('get_roodcard_status')) {
        function get_roodcard_status($data) {
        
            $roodcard = new roodcard();
            $status = $roodcard->getStatus($data);
            $status_roodcard = json_decode($status, true)['order_status'] ?? 'pending';

            if ($status_roodcard == 'processing') {
                $status_roodcard = 'pending';
            }elseif ($status_roodcard == 'pending') {
                $status_roodcard = 'pending';
            }elseif ($status_roodcard == 'reject') {
                $status_roodcard = 'reject';
            }elseif ($status_roodcard == 'completed') {
                $status_roodcard = 'completed';
            }
            
            return $status_roodcard;
        }
    }
     /*----------- ROODCARD API ---*/
 

     /*---------XPCARD ------*/
     if (!function_exists('xpcard_products')) {
        function xpcard_products($selected = null)
        {
            $xpcard = new xpcard();
            $data = '';
            foreach ($xpcard->getProducts() as $products ){
                $data .= '<option '. ($selected == $products['id'] ? 'selected' : '') .' data-price="'. $products['sale_price'] .'" value="'.$products['id'].'">'.$products['name'].'</option>';
            }
            return $data;
        }

    }
    if (!function_exists('get_xpcard_status')) {
        function get_xpcard_status($data) {
        
            $xpcard = new xpcard();
            $status = $xpcard->getStatus($data);
            $status_xpcard = json_decode($status, true)['items']['status'] ?? 'pending';

            if ($status_xpcard == 'processing') {
                $status_xpcard = 'pending';
            }elseif ($status_xpcard == 'pending') {
                $status_xpcard = 'pending';
            }elseif ($status_xpcard == 'reject') {
                $status_xpcard = 'reject';
            }elseif ($status_xpcard == 'completed') {
                $status_xpcard = 'completed';
            }
            
            return $status_xpcard;
        }
    }
    
    /*------- XPCARD ------*/
 /*----------- mzg API ---*/
      if (!function_exists('mzg_products')) {
        function mzg_products($selected = null)
        {
            $mzg = new mzg();
        
            $data = '';
      
            foreach ( $mzg->getProducts() ?? [] as $products ){
                $data .= '<option '. ($selected == $products['id'] ? 'selected' : '') .' data-price="'. $products['price'] .'" value="'.$products['id'].'">'.$products['name'].'</option>';
            }
            
            return $data;
        }

    }
     if (!function_exists('get_mzg_status')) {
        function get_mzg_status($data) {
        
            $mzg = new mzg();
            $status = $mzg->getStatus($data);
            $status_mzg = $status['status'] ?? 'pending';

            if ($status_mzg == 'pending') {
                $status_mzg = 'pending';
            }elseif ($status_mzg == 'canceled') {
                $status_mzg = 'reject';
            }elseif ($status_mzg == 'complate') {
                $status_mzg = 'completed';
            }
            
            return $status_mzg;
        }
    }
      /*----------- FOXEGAME API ---*/
      if (!function_exists('foxegame_products')) {
        function foxegame_products($selected = null)
        {
            $foxegame = new foxegame();
        
            $data = '';
          
            foreach ( $foxegame->getProducts()['products'] ?? [] as $products ){
                $data .= '<option '. ($selected == $products['id'] ? 'selected' : '') .' data-price="'. $products['price'] .'" value="'.$products['id'].'">'.$products['name'].'</option>';
            }
            
            return $data;
        }

    }
    if (!function_exists('get_foxegame_status')) {
        function get_foxegame_status($data) {
        
            $foxegame = new foxegame();
            $status = $foxegame->getStatus($data);
            $status_foxegame = $status['status'] ?? 'pending';

            if ($status_foxegame == 'processing') {
                $status_foxegame = 'pending';
            }elseif ($status_foxegame == 'pending') {
                $status_foxegame = 'pending';
            }elseif ($status_foxegame == 'reject') {
                $status_foxegame = 'reject';
            }elseif ($status_foxegame == 'completed') {
                $status_foxegame = 'completed';
            }
            
            return $status_foxegame;
        }
    }
     /*----------- FOXEGAME API ---*/
    if (!function_exists('fix_number')) {
        function fix_number($value) {
            return rtrim(rtrim(sprintf('%.8F', $value), '0'), ".");
        }
    }
    if (!function_exists('default_image')) {
        function default_image() {
            return asset('assets/images/default.jpg');
        }
    }
     if (!function_exists('used_bots_for_api')) {
        function used_bots_for_api() {
            return ['pubg','freefire','likee','bigolive','hiya','ahlan','oohla'];
        }
    }
}