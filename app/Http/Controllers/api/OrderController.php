<?php

namespace App\Http\Controllers\api;

use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{ 
    public function index(Request $request){

        $user = $request->user();


        $user = $request->user();

        $orders = Orders::Query(); 

        $orders->where('user_id', $user->id);

        $status = $request->status;
        if ($status) {
            $orders->whereIn('status',$status);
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

        $orders = $orders->paginate($perPage);
        
        $data = $orders->map(function ($order) {

                return [
                    'id' => $order->id,
                    'tracking' => $order->tracking,
                    'field' => $order->tracking,
                    'price' => $order->tracking,
                    'walletBefore' => $order->tracking,
                    'walletAfter' => $order->wall,
                    'tracking' => $order->tracking,
                    'tracking' => $order->tracking,
                    'createdAt' => $order->created_at->format('Y-m-d H:i:s')
                ];
        });
       
        return [
            'total' => $orders->total(),
            'orders' => $data,
            'current_page' => $orders->currentPage(),
            'last_page' => $orders->lastPage(),
            'per_page' => $orders->perPage(),
            'from' => $orders->firstItem(),
            'to' => $orders->lastItem(),
        ];
        

    }

    public function create(Request $request){

        $user = $request->user();

        

    }

    public function show(Request $request, $id){

        $user = $request->user();

        

    }

   

}
