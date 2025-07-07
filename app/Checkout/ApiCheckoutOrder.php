<?php

namespace App\Checkout;

use App\Models\Orders;
use App\Models\Blackuser;
use App\Models\ProductCards;
use Illuminate\Http\Request;
use App\Apis\Helper\ApiTrait;
use App\Apis\SmsProviders;
use App\Models\ApiProvider;
use App\Models\OrderItem;
use Carbon\Carbon;

class ApiCheckoutOrder
{
    public function api_checkout(Request $request, $user , $product){
 
        $msg = '';
        $msg_ar = '';
        $rejected_message = '';
 
        $quantity = $request->quantity ?? 1;
        
        
        if ($product->company->enable_qty == 'on' && $quantity < $product->company->minimum) {

            $msg = 'min Quantity '. $product->company->minimum;
            $msg_ar = 'أقل كمية '. $product->company->minimum;
            
        }elseif ($product->company->enable_qty == 'on' && $quantity > $product->company->maximum) {

            $msg = 'max Quantity '. $product->company->maximum;
            $msg_ar = 'أقصى كمية '. $product->company->maximum;
            
        }
        if($product->company->enable_field == 'on' && empty($request->field)){

            $msg = "custom field can't be empty";
            $msg_ar = "الحقل الإضافي إجباري";

        }

        if (!empty($msg)) {

            $ret['status'] = 'error';

            $ret['message'] = $msg;
            $ret['message_ar'] = $msg_ar; 

            return response()->json($ret);
        }
               

        $product_price = sale_price($product,$user);//the product price buy the user currency
        
        $qty = $product->company->enable_qty == 'on' ? $quantity : 1;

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
                $ret['status'] = 'error';
                $ret['message'] = 'Your Balance Is Insufficient';
                $ret['message_ar'] = 'ليس لديك رصيد كافي';
                
                return response()->json($ret);
            }
        }elseif ($order_total > $user->balance) {

            $ret['status'] = 'error';

            $ret['message'] = 'Your Balance Is Insufficient';
            $ret['message_ar'] = 'ليس لديك رصيد كافي';
            
            return response()->json($ret);
        }
            
        $prevBalance = $user->balance; 
        $newBalance = $prevBalance - $order_total; 
        $status = 'processing';
        $checking = Orders::where('user_id','=', $user->id)
                ->where('price','=', $product_price)
                ->where('total','=', $order_total)
                ->where('product_id','=', $product->id)
                ->where('created_at', '>=', Carbon::now()->subSecond(10)->toDateTimeString())->first();
            
        if ($checking) {
            
                $msg = 'يرجى الإنتضار 10 تواني لعمل طلب أخر';    
                $ret['msg'] = 'warning';
    
                $ret['message'] = $msg;
                $ret['message_ar'] = $msg;
                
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
            'custom_field'=> $request->field ?? '',
            'status' => $status,
            'dist_id' => $user->distributor,
            'field_name' => $request->field_name,
            'by_api' => $request->by_mobile ? 'mobile' : 'yes',
            'type' => $product->type,
            'provider_api' => $product->selected_api
        ]);

        $user->update([
            'balance' => $user->balance - $order_total,
        ]);
      
   
        $blacklist = false;
        $blacklist_reason = '';
        
        $fetch_blacklist_user = Blackuser::where('user_id',$request->field)->first();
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

                $ret['status'] = 'error';

                $msg = 'Quantity Available In Stock : ' . count($cards);

                $ret['message'] = $msg;
                $ret['message_ar'] = 'الكمية المتوفرة في المخزون : ' . count($cards);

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
                $status = 'completed';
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
                $ret['message_ar'] = $msg;
                
                return response()->json($ret);
            }
        }
        
        $order->update([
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
        if ($status == 'reject') {
            $user->update([
                'balance' => $user->balance + $order->total
            ]);
        }
        $msg = '';
    
        $ret['status'] = 'success';

        $ret['message'] = "Order Created Successfully";
        $ret['message_ar'] = "تم إنشاء الطلب بنجاح";

        $ret['order'] = [
            'created_at' => $order->created_at->format('Y-m-d H:i:s'),
            'order_id' => $order->tracking,
            'product_name' => $order->product->name,
            'quantity' => $order->quantity,
            'order_total' => $order->total,
            'status' => ($order->status == 'blacklist' ? 'processing' : $order->status),
            'field' => $order->custom_field,
        ];
        
        if (isset($result_card)) {
            $ret['data'] = $result_card;
        }
        if (isset($api_orderdata)) {
            $ret['data'] = $api_orderdata;
        }
        return response()->json($ret);
        
    }


}