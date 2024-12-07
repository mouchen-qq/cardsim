<?php

namespace App\Http\Controllers\api;

use App\Apis\checkPlayer;
use App\Apis\Xpcard;
use App\Models\User;
use App\Models\Orders;
use App\Models\Products;
use Illuminate\Http\Request;
use App\Checkout\ApiCheckoutOrder;
use App\Http\Controllers\Controller;
use App\Models\ApiProvider;
use App\Models\ProductFields;

class ApiController extends Controller
{

    public function balance(Request $request){
        $user = $request->user;
        if ($user) {
            $ret['status'] = 'success';
            $ret['balance'] = num_s($user->balance);
            $ret['email'] = $user->email;
            return response()->json($ret);
        }
            $ret['status'] = 'error';
            $ret['message'] = 'something wrong! contact us';
            return response()->json($ret);
    }

    public function products(Request $request){
        $products = Products::where('status','active')->get();
        if (count($products) > 0) {
            $data = [];
            foreach($products as $product){
                $data[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => sale_price($product,$request->user),
                    'min_qty' => $product->company->enable_qty == 'on' ? $product->company->minimum : '1',
                    'max_qty' => $product->company->enable_qty == 'on' ? $product->company->maximum : '1',
                    'status' => $product->visibility,
                    'custom_field' => $product->company->enable_field == 'on' ? $product->company->custom_field : '',
                ];
            }

            
            $ret['status'] = 'success';
            $ret['products'] = $data;
            return response()->json($ret);

        } 
            $ret['status'] = 'error';
            $ret['message'] = 'empty-products';
            return response()->json($ret); 
    }
   
   public function create_order(Request $request,ApiCheckoutOrder $checkout){
        $user = $request->user;
        $product = $request->product;
        $product = Products::where('id',$request->product)->where('status','active')->where('visibility','active')->first();

        if ($product) {
            return $checkout->api_checkout($request,$user,$product);
        }

        $ret['status'] = 'error';

        $ret['message'] = 'Invalid Or Inactive Product';
        $ret['message_ar'] = 'الطلب غير متوفر';
        
        return response()->json($ret);
   }
   public function order_details(Request $request){
        $user = $request->user;
        $value = $request->order_id;
        
        $order = Orders::query();
        if (!empty($value)) {
            $order->where(function($query) use ($value){
                $query->where('id',$value)
                ->orWhere('tracking',$value);
            });
        }
        $order = $order->where('user_id',$user->id)->first();
      

        if ($order && !empty($value)) {
        
                $ret['status'] = 'success';
    
                $ret['status'] = ($order->status == 'blacklist' ? 'processing' : $order->status);

                $ret['details'] = [
                    'created_at' => $order->created_at,
                    'order_id' => $order->tracking,
                    'product_name' => $order->product->name,
                    'quantity' => $order->quantity,
                    'order_total' => num_s($order->total),
                    'field' => $order->custom_field,
                ];
                if (!empty($order->reject_reason) && $order->status == 'reject') {
                    $ret['reason'] = $order->reject_reason;
                }
                if (!empty($order->notes) && $order->status == 'completed') {
                    $ret['additional_data'] = $order->notes;
                }
                
                return response()->json($ret);
        }
            $ret['result'] = 'error';
            $ret['message'] = 'invalid-order-id';
            return response()->json($ret);
    }
    public function check_player(Request $request){
        
        $playerid = $request->playerid;
        $type = $request->type;
        $user = $request->user;

        $bots = used_bots_for_api();
        $allowed = $user->selected_bots;

        $result = ''; 

        if ($user->player_search_visibility == 'on') {
            if (!empty($playerid) && !empty($type) && in_array($type,$bots) && in_array($type,$allowed)) {

                if ($type == 'pubg') {
                    $result = checkPlayer::pubg($playerid);
                }elseif ($type == 'freefire') {
                    $result = checkPlayer::freefire($playerid);
                }elseif ($type == 'likee') {
                    $result = checkPlayer::likee($playerid);
                }elseif ($type == 'bigolive') {
                    $result = checkPlayer::bigolive($playerid);
                }elseif ($type == 'hiya') {
                    $result = checkPlayer::hiya($playerid);
                }elseif ($type == 'ahlan'  || $type == 'oohla') {//xpcard ids
                    $provider = ApiProvider::where('name','Xpcard')->first();
                    $xpcard = new Xpcard($provider);
                    $result = $xpcard->checkplayer($playerid,$type);
                }
    
                if (!empty($result)) {
                  
                    $ret['result'] = 'success';
    
                    $ret['player_id'] = $playerid;
    
                    $ret['player_name'] = $result;
    
                    return response()->json($ret);
    
                }else{
    
                    $ret['result'] = 'error';
    
                    $ret['message'] = 'invalid-player-id';
    
                    return response()->json($ret);
                }
            }
       
            $ret['result'] = 'error';
    
            $ret['message'] = 'invalid-fields';
    
            $ret['bots_allowed_type'] = $allowed;
    
            return response()->json($ret);
        }
        $ret['result'] = 'error';
    
        $ret['message'] = 'permission-denied';


        return response()->json($ret);
            
    }

}
