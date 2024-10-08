<?php

namespace App\Checkout;

use Closure;
use Validator;
use Carbon\Carbon;
use App\Models\Orders;
use App\apis\xpcard;
use App\apis\roodcard;
use App\apis\foxegame;
use App\apis\mzg;
use App\Models\Products;
use App\Models\ProductCards;
use App\Models\Smmproviders;
use App\Models\A2zproviders;
use Illuminate\Http\Request;
use App\Models\Blackuser;
use App\apis\smsnumbers\smsnumbers;
use Illuminate\Support\Facades\Auth;
use App\apis\apiproviders\apiproviders;
use App\apis\a2zproviders\ApiA2zProviders;
use App\Models\JobOrders;

class CheckoutOrder
{
    public function checkout(Request $request){
        
        $validator = Validator::make($request->all(), [

            'product'=>'required',

        ]);
        if ($validator->errors()->has('product')) {

            $msg = 'يرجى إختيار المنتج';

            $ret['msg'] = 'warning';
            $ret['message'] = $msg; 

            return response()->json($ret);

        } else {
            $product = Products::FindOrFail($request->product);
            $validator = Validator::make($request->all(), [
                'custom_field' => [
                    function (string $attribute, mixed $value, Closure $fail) use($product) {
                        if ($product->company->enable_field == 'on' && empty($value)) {
                            $fail('وجب إدخال '. $product->company->custom_field);
                        }
                    },
                ],
                'quantity' => [
                    function (string $attribute, mixed $value, Closure $fail) use($product) {
                        if (!is_numeric($value)) {
                            $fail('يرجى ادخال كمية صحيحة');
                        }elseif ($product->company->enable_qty == 'on' && $value < $product->company->minimum) {
                            $fail('أقل كمية '. $product->company->minimum);
                        }elseif ($product->company->enable_qty == 'on' && $value > $product->company->maximum) {
                            $fail('أقصى كمية '. $product->company->maximum);
                        }
                    },
                ],
                'field_name' => [
                    function (string $attribute, mixed $value, Closure $fail) use($product,$request) {
                        $PlayerCheckSession = session()->get('PlayerCheck');
                        if ($product->company->check_player_enable == 'on'  && $product->company->check_player_required == 'yes' && empty($value)) {
                            $fail('وجب التحقق من '. $product->company->custom_field);
                        }elseif($product->company->check_player_enable == 'on' && !empty($value) && ($PlayerCheckSession['id'] != $request->custom_field)){
                            $fail('وجب التحقق من '. $product->company->custom_field);
                        }
                    },
                ],
              
            ]);
            if ($validator->fails()) {
            
                $msg = $validator->errors()->first();
    
                $ret['msg'] = 'warning';
    
                $ret['message'] = $msg;
                
                return response()->json($ret);
    
            }else{
    

                $user = Auth::user();

                $product_price = sale_price($product,$user);
                
                $qty = $product->company->enable_qty == 'on' ? $request->quantity : 1;

                $order_total = $product_price * $qty;

                //start dist profit 
                $order_profit = ($product_price - $product->cost_price) * $qty;
                $dist_profit = 0;

                if ($user->role_as == "customer" && $user->distributor != null && $user->dist) {
                    
                    if($user->dist != null && $user->dist->earningSystem == "on"){
                        
                        $custom_price = ($product->cost_price + ($product->cost_price * ($user->dist->earning_admin_value / 100))) * $qty; // ------------ get cost price + admin value earning
                        
                        $order_profit = $custom_price - ($product->cost_price * $qty);
                        
                        $dist_profit = $order_total - $custom_price; //GET DIST earning (total of order - custom price)

                    }else{
                        $dist_profit = $order_profit * ($user->dist->commission / 100);
                    }
                }
                //end dist profit 

                if ($order_total > $user->balance) {

                    $ret['msg'] = 'warning';
    
                    $ret['message'] = 'ليس لديك رصيد كافي';
                    
                    return response()->json($ret);
                }
                  
                $prevBalance = $user->balance; 
                $newBalance = $prevBalance - $order_total; 
                $status = 'processing';

                $checking = Orders::where('user_id','=', Auth::id())
                ->where('price','=', $product_price)
                ->where('total','=', $order_total)
                ->where('product_id','=', $product->id)
                ->where('created_at', '>=', Carbon::now()->subSecond(40)->toDateTimeString())->first();
            
                if ($checking) {
                    
                        $msg = 'يرجى الإنتضار 40 تانية لعمل طلب أخر';    
                        $ret['msg'] = 'warning';
            
                        $ret['message'] = $msg;
                        
                        return response()->json($ret);
                }

                $order = Orders::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'tracking' => generate_order_tracking(),
                    'price' => $product_price,
                    'quantity' => $qty,
                    'total' => $order_total,
                    'profit' => $order_profit > 0 ? $order_profit : 0,
                    'prev_balance'=> $prevBalance,
                    'new_balance'=> $newBalance,
                    'custom_field'=> $request->custom_field ?? '',
                    'status' => $status,
                    'dist_id' => $user->distributor,
                    'field_name' => $request->field_name,
                    'type' => $product->company->type,
                    'provider_api' => $product->selected_api
                ]);

                $user->update([
                    'balance' => $user->balance - $order_total,
                ]);
                
                $blacklist = false;
                $blacklist_reason = '';
                
                $fetch_blacklist_user = Blackuser::where('user_id',$request->custom_field)->first();
                if (!empty($fetch_blacklist_user)) {
                        $blacklist = true;
                        $blacklist_reason = $fetch_blacklist_user->user_note;
                    }
             
                if ($blacklist) {
                    
                    $status = 'blacklist';
                    
                }elseif ($product->company->type == 'manually') {

                    $status = 'processing';

                }elseif ($product->company->type == 'cards') {

                    $cards = ProductCards::where('product_id',$product->id)->where('status','new')->take($qty)->pluck('code')->toArray();
                    if (count($cards) < $qty) {

                        $order->delete();

                        $user->update([
                            'balance' => $user->balance + $order_total,
                        ]);

                        $msg = 'الكمية المتوفرة فالمخزون : ' . count($cards);
    
                        $ret['msg'] = 'warning';
            
                        $ret['message'] = $msg;

                        return response()->json($ret);

                    }else{
                        
                        foreach ($cards as $card) {
                            ProductCards::where('code',$card)->where('product_id',$product->id)->update([
                                'used_in' => date('Y-m-d H:i:s'),
                                'user_id' => $user->id,
                                'status' => 'used',
                            ]);
                        }
                        $result_card = json_encode($cards);
                        $status = 'completed';
                    }
                   

                }elseif ($product->company->type == 'apis') {
                    $smmproviders = Smmproviders::select('name')->pluck('name')->toArray();
                    $a2zproviders = a2zproviders_names();
           
                    if ($product->selected_api == 'xpcard' && $product->api_productid != null) {
                        
                        $xpcard = new xpcard();
                        $result = $xpcard->createOrder($product->api_productid, $request->custom_field, $qty);
                        
                        $r = json_decode($result, true)['result'] ?? '';
                        $id = json_decode($result, true)['order_id'] ?? '';
                        $api_orderdata = json_decode($result, true)['phone'] ?? '';

                        if ($r == 'success') {
                            $status ='pending';
                        }elseif($r == 'error'){
                            $status ='reject';  
                                $user->update([
                                    'balance' => $user->balance + $order_total,
                                ]);
                        }else{
                            $status ='processing';  
                        }
                        $api_orderid = $id;
                    }elseif ($product->selected_api == 'roodcard' && $product->api_productid != null){
                        $roodcard = new roodcard();
                        $result = $roodcard->createOrder($product->api_productid, $request->custom_field, $qty);
                                                
                        $r = json_decode($result, true)['msg'] ?? '';
                        $id = json_decode($result, true)['order_id'] ?? '';
                        $api_orderdata = json_decode($result, true)['phone'] ?? '';
                     
                        
                        if ($r == 'success') {
                            $status ='pending';
                        }elseif($r == 'warning'){
                            $status ='reject';  
                                $user->update([
                                    'balance' => $user->balance + $order_total,
                                ]);
                        }else{
                            $status ='processing';  
                        }
                        $api_orderid = $id;
                    }elseif ($product->selected_api == 'mzg' && $product->api_productid != null){
                        $mzg = new mzg();
                        $data = [
                            'product_id' => $product->api_productid,
                            'quantity' => $qty,
                            'phone_number' => '',
                            'user_id' => $request->custom_field
                        ];
                        $result = $mzg->createOrder($data);
                                                            
                      
                        $r = $result->order->status ?? '';
                        $id =  $result->order->id ?? '';
                     
                       
                        if ($r == 'pending') {
                            $status ='pending';
                        }elseif($r == 'canceled'){
                            $status ='reject';  
                                $user->update([
                                    'balance' => $user->balance + $order_total,
                                ]);
                        }else{
                            $status ='processing';  
                        }
                        $api_orderid = $id;
                    }elseif ($product->selected_api == 'foxegame' && $product->api_productid != null){
                        $foxegame = new foxegame();
                        $data = [
                            'product' => $product->api_productid,
                            'quantity' => $qty,
                            'fields' => [
                                $request->custom_field
                            ]
                        ];
                        $result = $foxegame->createOrder($data);
                        
                     
                   
                        if ($result->status == 'success') {
                            $result = $result->order;
                            $order_status = $result->status ?? '';
                            $api_orderid = $result->order_id ?? '';
                          

                            if ($order_status == 'processing' || $order_status == 'pending') {
                                $status ='pending';
                            }elseif($order_status == 'completed'){
                                $status ='completed';  
                            }elseif($order_status == 'reject'){
                                $status ='reject'; 
                                 $user->update([
                                    'balance' => $user->balance + $order_total,
                                ]);
                            }else{
                                $status ='processing';  
                            }
                        }                            
                      
                    }elseif (!empty($smmproviders) && in_array($product->selected_api,$smmproviders)){
                        $smmproviders = Smmproviders::where('name',$product->selected_api)->first();
                        if ($smmproviders->name != null) {
                            $api = new apiproviders($smmproviders->url,$smmproviders->token);
                            $data = ['service' => $product->api_productid, 'link' => $request->custom_field, 'quantity' => $qty];
                            $result = $api->order($data);//"order": 5000000374
                      
                            if (!empty($result->error)) {
                                $order->delete();

                                $user->update([
                                    'balance' => $user->balance + $order_total,
                                ]);

                                $msg = 'يرجى التحقق من البيانات';
            
                                $ret['msg'] = 'warning';
                    
                                $ret['message'] = $msg;
                                
                                return response()->json($ret);

                            }elseif (!empty($result->order)) {
                                
                                $api_orderid = $result->order;
                                $status ='pending';
                            }
                        }
                    }elseif (!empty($a2zproviders) && in_array($product->selected_api,$a2zproviders)){
                        $a2zproviders = A2zproviders::where('name',$product->selected_api)->first();
                        if ($a2zproviders->name != null) {
                            $api = new ApiA2zProviders($a2zproviders->url,$a2zproviders->token);
                            $data = [
                                'code' => $product->api_productid,
                                'playerID' => $request->custom_field,
                                'qty' => $qty
                            ];
                            $result = $api->createOrder($data);
                         
                            if ($result->status == 'OK') {
                                $result = $result->data;
                                $order_status = $result->status ?? '';
                                $api_orderid = $result->order_id ?? '';
    
                                if ($order_status == 'wait') {
                                    $status ='pending';
                                }elseif($order_status == 'accept'){
                                    $status ='completed';  
                                }elseif($order_status == 'reject'){
                                    $status ='reject';  
                                     $user->update([
                                      'balance' => $user->balance + $order_total,
                                    ]);
                                }else{
                                    $status ='processing';  
                                }
                            }
                        }
                    }elseif ($product->selected_api == 'bot_pubg') {

                        $cardsCount = ProductCards::where('product_id',$product->id)->where('status','new')->count();
                        if ($cardsCount == 0) {

                            $order->delete();

                            $user->update([
                                'balance' => $user->balance + $order_total,
                            ]);

                            $msg = 'عدرا هدا المنتج غير متوفر';
        
                            $ret['msg'] = 'warning';
                
                            $ret['message'] = $msg;

                            return response()->json($ret);

                        }else{
                            $card = ProductCards::where('product_id',$product->id)->where('status','new')->first();
                            if ($cardsCount == 1) {
                                $product->update([
                                    'visibility' => 'inactive'
                                ]);
                            }
                            $api_orderid = $card->code;
                            $card->update([
                                'used_in' => date('Y-m-d H:i:s'),
                                'user_id' => $user->id,
                                'status' => 'used',
                            ]);
                          
                            $status = 'pending';
                        }
                        
                    }
                    
                }elseif ($product->company->type == 'numbers') {
                    if ($product->selected_api == 'smsactivate' && $product->api_number_service != null && $product->api_number_country != null) {//Create order sms-activate
                        $smsactivate = get_custom_api_data('smsactivate');
                        $buynumber = smsnumbers::buy_number($smsactivate->url,$smsactivate->token,$product->api_number_service,$product->api_number_country);
                        
                        if (str_contains($buynumber, ':')) {
                            $array = explode(":", $buynumber);
                            $api_orderid = $array[1];//order id
                            $api_orderdata = '+'. $array[2];//number
                            $status ='pending';
                        }else{
                            $order->delete();

                            $user->update([
                                'balance' => $user->balance + $order_total,
                            ]);

                            $msg = 'لايوجد ارقام حاليا';
        
                            $ret['msg'] = 'warning';
                
                            $ret['message'] = $msg;
                            
                            return response()->json($ret);
                        }
                    }elseif ($product->selected_api == 'smshub' && $product->api_number_service != null && $product->api_number_country != null) {
                        
                        $smshub = get_custom_api_data('smshub');

                        $buynumber = smsnumbers::buy_number($smshub->url,$smshub->token,$product->api_number_service,$product->api_number_country);
                        if (str_contains($buynumber, ':')) {

                            $array = explode(":", $buynumber);
                            $api_orderid = $array[1];//order id
                            $api_orderdata = '+'. $array[2];//number
                            $status ='pending';
                        }else{
                            $order->delete();

                            $user->update([
                                'balance' => $user->balance + $order_total,
                            ]);

                            $msg = 'لايوجد ارقام حاليا';
        
                            $ret['msg'] = 'warning';
                
                            $ret['message'] = $msg;
                            
                            return response()->json($ret);
                        }
                    }
                
                     
                }
                if ($status == 'pending' && isset($api_orderid)) {
                    JobOrders::create([
                        'order_id' => $order->id,
                        'provider' => $product->selected_api,
                    ]);
                }
                Orders::where('id',$order->id)->update([
                    'result_cards'   => isset($result_card) ? $result_card : '',
                    'api_orderid'   => isset($api_orderid) ? $api_orderid : '',
                    'api_orderdata'   => isset($api_orderdata) ? $api_orderdata : '',
                    'status' => $status,
                    'dist_profit' => $dist_profit > 0 ? $dist_profit : 0,
                    'reject_reason' => !empty($blacklist_reason) ? $blacklist_reason : ''
                ]);  
                telegram_alert($order);   
                $data = (object) [ //user logs
                    'user_id' => $user->id,
                    'amount' => $order->total,
                    'prevbalnce' => $prevBalance,
                    'newbalance' => $user->balance,
                    'action_id' => $order->tracking,
                    'action' => 'neworder'
                ];
                create_user_log($data);

             
                if ($user->role_as == "customer" && $user->distributor != null && $user->dist && $dist_profit > 0 && $status == 'completed') { //add dist profit if order completed
                    $dist = $user->dist;
                    $dist->update([
                        'dist_profit' => $dist->dist_profit + $dist_profit,
                    ]);
                }
                
                  if ($status == 'completed') {
                    $user->update([
                        'level_score' => $user->level_score + $order->total
                    ]);
                    $user->upgradeLevel();
                }    
                $msg = '';
        
                $ret['msg'] = 'success';
    
                $ret['message'] = "تم إنشاء الطلب";
                
                return response()->json($ret);
                
            }

        }
        

        
    }
}