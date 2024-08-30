<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pages;
use App\Models\Products;
use Illuminate\Http\Request;
use App\Checkout\CheckoutOrder;
use App\Models\Orders;

class ApiController extends Controller
{


   public function products(){
    $products = Products::where('status','active')->get(['id','name','sale_price']);
    if ($products) {
       
        $ret['status'] = 'ok';
        $ret['products'] = $products;
        return response()->json($ret);

    }
        $ret['status'] = 'error';
        $ret['message'] = 'empty';
        return response()->json($ret);
   }
   
   public function create_order(Request $request,CheckoutOrder $checkout){
        
        $key = $request->header('Authorization');
        $user = User::where('api-key',$key)->first();

        return $checkout->checkout($request,$user);
   }
   public function check_api(Request $request){
        
    $order = Orders::where('id',$request->order_id)->get(['id','status']);

    if ($order) {
        $ret['result'] = 'success';
        $ret['order'] = $order;
        return response()->json($ret);
    }
        $ret['result'] = 'error';
        $ret['message'] = 'invalid-order-id';
        return response()->json($ret);
}

}
