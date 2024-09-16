<?php

namespace App\Http\Controllers\user;

use Validator;  
use App\Models\Orders;
use App\Helpers\UserPanel;
use Illuminate\Http\Request;
use App\Checkout\CheckoutOrder;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
 
class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $orders = Orders::where('user_id',Auth::id())->latest()->paginate(8);
    
        return view('user.orders',compact('orders')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, CheckoutOrder $CheckoutOrder)
    {
        return $CheckoutOrder->checkout($request);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function order_details(Request $request)
    {
        $order = Orders::where('user_id',Auth::id())->where('id',$request->value)->first();
        
        if ($order) {
            $msg = UserPanel::order_more_details($order);

            $ret['msg'] = 'success';

            $ret['message'] = $msg;
            
            return response()->json($ret);
        }
        $ret['msg'] = 'warning';

        $ret['message'] = 'حصل خطأ ما';
        
        return response()->json($ret);
        
    }
    public function orders_search(Request $request)
    {   
        $status = $request->options;
        $value = $request->search;
        $orders = Orders::query();
        $orders->where('user_id','=',Auth::id());
        
        if (!empty($status)) {
            $orders->where('status',$status);
        }
        $orders->where(function($query) use ($value){
            $query->Where('id','like','%'.$value. '%')
            ->orWhere('tracking','like','%'.$value. '%')
            ->orWhere('custom_field','like','%'.$value. '%')
            ->orWhereHas('product', function ($query) use ($value) {
                $query->where('name', 'LIKE', '%'.$value. '%');
            });
        });
        
        $orders = $orders->latest()->paginate(8);
        if ($orders->count() > 0) {
            $msg = UserPanel::order_details($orders);

            $ret['msg'] = 'success';

            $ret['message'] = $msg;
            
            return response()->json($ret);
        }
        $ret['msg'] = 'warning';

        $ret['message'] = 'error';
        
        return response()->json($ret);
        
    }
    
}
