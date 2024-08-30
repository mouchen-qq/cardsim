<?php

namespace App\Http\Controllers\dist;

use Validator;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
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
        //$used = Vouchers::where('buyer_id',Auth::id())->where('type','dist')->where('status','used')->count();
        //$notused = Vouchers::where('buyer_id',Auth::id())->where('type','dist')->where('status','new')->count();

        $customers = User::where('distributor',Auth::id())->where('role_as','customer')->latest()->paginate();
        if(request()->ajax()){
            $value = $request->search;
            $customers = User::query();
            $customers->where('distributor','=',Auth::id())->where('role_as','customer');
            $customers->where(function($query) use ($value){
                $query->Where('name','like','%'.$value. '%')
                    ->orWhere('email','like','%'.$value. '%')
                    ->orWhere('phone','like','%'.$value. '%');
            });
            
            $customers = $customers->latest()->paginate();

            if ($customers->count() > 0) {

                $msg = View::make('dist.tables.customers',['customers' => $customers])->render();
            
                $ret['msg'] = 'success';

                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');

                return response()->json($ret);
            }
            $ret['msg'] = 'warning';

            $ret['message'] = 'error';
            
            return response()->json($ret);
        }
        return view('dist.customers',compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name' => ['required', 'string', 'max:30','min:3','unique:users,name'],
            'email' => ['required', 'string', 'unique:users,email'],
            'phone' => ['required', 'numeric'],
            'password' => ['required', 'string', 'min:8'],

        ]);
        if ($validator->fails()) {


            $msg = $validator->errors();
            
            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'adress' => $request->adress,
                'password' => Hash::make($request->password),
                'distributor' => Auth::id(),
                'role_as' => 'customer',
                 'earning_dist_value' => !empty($request->earning_dist_value) ? $request->earning_dist_value : 0,
            ]);
            if ($user) {
                $user->markEmailAsVerified();
                $ret['msg'] = 'success';

                $ret['message'] = 'تم انشاء الحساب';
                
                return response()->json($ret);
            }
        } 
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
        $customer = User::find($id);
        
        if ($customer) {
            return view('dist.editcustomer',compact('customer'));
        }
        return redirect()->route('dist.customer');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $customer = User::find($id);
        if ($customer) {
            $validator = Validator::make($request->all(), [
                'phone' => ['required', 'numeric'],
            ]);
            if ($validator->fails()) {
    
                $msg = $validator->errors();
                
                $ret['msg'] = 'warning';
    
                $ret['message'] = $msg;
                
                return response()->json($ret);
    
            }else{
                $customer->update([
                    'phone' => $request->phone,
                    'adress' => $request->adress,
                    'earning_dist_value' => !empty($request->earning_dist_value) ? $request->earning_dist_value : 0,
                ]);
            
                $ret['msg'] = 'success';

                $ret['message'] = 'تم تعديل الحساب';
                
                return response()->json($ret);
            } 
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
