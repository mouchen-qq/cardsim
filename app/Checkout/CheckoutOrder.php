<?php

namespace App\Checkout;

use Closure;
use Validator;
use Carbon\Carbon;
use App\Models\Orders;
use App\Models\Products;
use App\Models\ProductCards;
use Illuminate\Http\Request;
use App\Models\Blackuser;
use Illuminate\Support\Facades\Auth;
use App\Apis\Helper\ApiTrait;
use App\Models\OrderItem;
use Illuminate\Support\Str;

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

                if (($user->enable_negative == 'on' && $user->negative_value != 0)) {
                    if (($user->balance - $order_total) < -$user->negative_value) {
                        $ret['msg'] = 'warning';
    
                        $ret['message'] = 'ليس لديك رصيد كافي';
                        
                        return response()->json($ret);
                    }
                }elseif ($order_total > $user->balance) {

                    $ret['msg'] = 'warning';
    
                    $ret['message'] = 'ليس لديك رصيد كافي';
                    
                    return response()->json($ret);
                }
                if ($product->enable_stock == 'active' && $qty > $product->stock) {
                    $ret['msg'] = 'warning';
    
                    $ret['message'] = 'الكمية غير متوفرة';
                    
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
                    'type' => $product->type,
                    'uuid' => Str::uuid()
                ]);

                $user->decrement('balance', $order_total);
                
                if ($product->enable_stock == 'active') {

                    $product->decrement('stock', $qty);

                }

                $blacklist = false;
                $blacklist_reason = '';
                
                $fetch_blacklist_user = Blackuser::where('user_id',$request->custom_field)->first();
                if ($fetch_blacklist_user !== null) {
                        $blacklist = true;
                        $blacklist_reason = $fetch_blacklist_user->user_note;
                    }
             
                if ($blacklist) {
                    
                    $status = 'blacklist';
                    
                }elseif ($product->type == 'manually') {

                    $status = 'processing';

                }elseif ($product->type == 'cards') {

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

                            OrderItem::create([
                                'order_id' => $order->id,
                                'key' => '-',
                                'value' => $card
                            ]);

                        }
                        
                        $status = 'completed';//NEW STATUS     
                    }
                   

                }elseif ($product->type == 'apis') {
                    $response = ApiTrait::new_api_order($order, $order->product, $order->quantity);
                    $status = $response['api_order_status'] ?? 'pending';
                    
                }elseif ($product->type == 'numbers') {

                    $resultNumber = ApiTrait::new_api_number_order($order, $order->product, $order->quantity);
          
                    $status = $resultNumber['api_order_status'] ?? '';

                    if (!empty($status)) {
                        $status = 'pending';
                    }else{
                        $user->update([
                            'balance' => $user->balance + $order->total,
                        ]);
        
                        $order->delete();
        
                        $msg = 'لايوجد ارقام حاليا';
        
                        $ret['msg'] = 'warning';
            
                        $ret['message'] = $msg;
                        
                        return response()->json($ret);
                    }
                }
              
                Orders::where('id',$order->id)->update([
                    'status' => $status,
                    'dist_profit' => $dist_profit > 0 ? $dist_profit : 0,
                    'reject_reason' => !empty($blacklist_reason) ? $blacklist_reason : ''
                ]); 

                if (get_setting('telegram_id')) {
                    telegram_alert($order); 
                }  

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

                if ($status == 'reject') {
                    $user->update([
                        'balance' => $user->balance + $order->total
                    ]);
                }

                $msg = '';
        
                $ret['msg'] = 'success';
    
                $ret['message'] = "تم إنشاء الطلب";
                
                return response()->json($ret);
                
            }

        }
    }

    
       
}