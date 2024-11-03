<?php

namespace App\Http\Controllers\api\dist;

use Validator;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Orders;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) 
    {

        $user = $request->user();
        $customers = User::Query(); 

        $customers->where('distributor',$user->id)->where('role_as','customer');


        $search = $request->search;
        if ($search) {
            $customers->where(function($query) use ($search){
                $query->Where('id','like','%'.$search. '%')
                ->orWhere('name','like','%'.$search. '%')
                ->orWhere('phone','like','%'.$search. '%')
                ->orWhere('email','like','%'.$search. '%');
            });
        }

        $perPage = $request->perPage ?? 12;

        $customers = $customers->latest()->paginate($perPage);

        $data = $customers->map(function ($customer) {

            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
                'balance' => $customer->balance,
                'dist_earning_rate' => $customer->earning_dist_value,
                'created_at' => $customer->created_at->format('Y-m-d H:i:s')
            ];
    });
   
        return [
            'status' => $customers->total() > 0 ? true : false,
            'total' => $customers->total(),
            'data' => $data,
            'current_page' => $customers->currentPage(),
            'last_page' => $customers->lastPage(),
            'per_page' => $customers->perPage(),
            'from' => $customers->firstItem(),
            'to' => $customers->lastItem(),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create(Request $request)
    {
        $user = $request->user();
        $request->validate([
            'name' => ['required', 'string', 'max:30','min:3','unique:users,name'],
            'email' => ['required', 'string', 'unique:users,email'],
            'phone' => ['required', 'numeric'],
            'password' => ['required', 'string', 'min:8'],

        ]);
       
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'adress' => $request->adress,
            'password' => Hash::make($request->password),
            'distributor' => $user->id,
            'role_as' => 'customer',
            'earning_dist_value' => !empty($request->earning_dist_value) ? $request->earning_dist_value : 0,
        ]);
        if ($user) {
            $user->markEmailAsVerified();

            $ret['status'] = true;

            $ret['message'] = 'Account Created Successfully';
            $ret['message_ar'] = 'تم انشاء الحساب';
            
            return response()->json($ret);
        }
            $ret['status'] = false;

            $ret['message'] = 'Something wrong, please contact support';
            $ret['message_ar'] = 'حصل خطأ ما يرجى مراسلة الدعم';
            
            return response()->json($ret);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $request->validate([
            'user_id' => ['required', 'numeric'],
            'phone' => ['required', 'numeric'],
        ]);

        $customer = User::where('id',$request->user_id)->where('distributor',$user->id)->first();

        if ($customer) {
           
            $customer->update([
                'phone' => $request->phone,
                'adress' => $request->adress,
                'earning_dist_value' => !empty($request->earning_dist_value) ? $request->earning_dist_value : 0,
            ]);
        
            $ret['status'] = true;

            $ret['message'] = 'account updated successfully';
            $ret['message_ar'] = 'تم تعديل الحساب';
            
            return response()->json($ret);
        }
        $ret['status'] = false;

        $ret['message'] = 'user not found!';
        $ret['message_ar'] = 'مستخدم غير موجود';
        
        return response()->json($ret);
    }

    public function customer_orders(Request $request){
        $user = $request->user();


        $orders = Orders::Query(); 

        $orders->where('status','completed')
            ->WhereHas('user', function ($query) use ($user) {
                $query->where('distributor', $user->id);
            });

        $search = $request->search;
        if ($search) {
            $orders->where(function($query) use ($search){
                $query->Where('tracking','like','%'.$search. '%')
                ->orWhereHas('product', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%'.$search. '%');
                });
            });
        }

        $perPage = $request->perPage ?? 12;

        $orders = $orders->latest()->paginate($perPage);
        
        $data = $orders->map(function ($order) {

            return [
                'id' => $order->id,
                'tracking' => $order->tracking,
                'product_name' => $order->product->name ?? '',
                'user' => $order->user->name ?? '',
                'order_total' => $order->total,
                'profit' => $order->dist_profit,
                'status' => 'completed',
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


}
