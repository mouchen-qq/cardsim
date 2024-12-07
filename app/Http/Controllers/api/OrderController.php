<?php

namespace App\Http\Controllers\api;

use App\Apis\checkPlayer;
use App\Apis\Xpcard;
use App\Checkout\ApiCheckoutOrder;
use App\Models\ApiProvider;
use App\Models\Orders;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{ 
    public function index(Request $request){

        $user = $request->user();


        $orders = Orders::Query(); 

        $orders->where('user_id', $user->id);

        $status = $request->status;
        if ($status) {
            $statusArray = explode(',', $status);
            $orders->whereIn('status', $statusArray);
        }

        $search = $request->search;
        if ($search) {
            $orders->where(function($query) use ($search){
                $query->Where('id','like','%'.$search. '%')
                ->orWhere('tracking','like','%'.$search. '%')
                ->orWhere('custom_field','like','%'.$search. '%')
                ->orWhereHas('product', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%'.$search. '%');
                });
            });
        }

        $perPage = $request->perPage ?? 12;

        $orders = $orders->latest()->paginate($perPage);
        
        $data = $orders->map(function ($order) {

                $orderDetails = [];
                if ($order->product->company->type == "apis") {

                    $orderDetails = [
                        'additional_data' => $order->api_orderdata
                    ];

                }elseif ($order->product->company->type == "numbers") {

                    $orderDetails = [
                        'number' => $order->api_orderdata,
                        'sms_code' => empty($order->number_smscode) ? 'waiting...' : $order->number_smscode
                    ];

                }elseif ($order->product->company->type == "cards") {

                    $orderDetails = [
                        'cards' => $order->result_cards
                    ];

                }


                return [
                    'id' => $order->id,
                    'tracking' => $order->tracking,
                    'product_name' => $order->product->name ?? '',
                    'product_price' => $order->price,
                    'quantity' => $order->quantity,
                    'order_total' => $order->total,
                    'wallet_balance_before' => $order->prev_balance,
                    'wallet_balance_after' => $order->new_balance,
                    'field' => [
                        'name' => $order->product->company->custom_field,
                        'value' => $order->custom_field,
                        'value_checked_name' => $order->field_name,
                    ],
                    'order_details' => [],
                    'status' => $order->status,
                    'reject_reason' => $order->status == 'reject' ? $order->reject_reason : '',
                    'added_details' => $order->status == 'complete' ? $order->notes : '',
                    'created_at' => $order->created_at->format('Y-m-d H:i:s')
                ];
        });
       
        return [
            'status' => $orders->total() > 0 ? true : false,
            'total' => $orders->total(),
            'orders' => $data,
            'current_page' => $orders->currentPage(),
            'last_page' => $orders->lastPage(),
            'per_page' => $orders->perPage(),
            'from' => $orders->firstItem(),
            'to' => $orders->lastItem(),
        ];
        

    }

    public function create(Request $request,ApiCheckoutOrder $checkout){

        $request->validate([
            'product'  => 'required',
        ]);

        $user = $request->user();
        
        $product = $request->product;

        $product = Products::where('id',$request->product)->where('status','active')->where('visibility','active')->first();

        if (!$product) {

            $ret['status'] = 'error';

            $ret['message'] = 'Invalid Or Inactive Product';
            
            return response()->json($ret);
        }

        return $checkout->api_checkout($request,$user,$product);
        
        

    }

    public function show(Request $request, $id){

        $user = $request->user(); 

        

    }

    public function check_field(Request $request){

        
        $request->validate([
            'player_id'    => 'required',
            'type'    => 'required',
        ]);

        $user = $request->user(); 
        $playerid = $request->player_id;
        $type = $request->type;
        
        $bots = used_bots_for_api();

        if (in_array($type,$bots)) {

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
            }
            if (empty($result) || $type == 'ahlan'  || $type == 'oohla') {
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
    
        $ret['message'] = 'invalid-type';

        $ret['bots_allowed_type'] = $bots;

        return response()->json($ret);

        

    }

   

}
