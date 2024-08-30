<?php

namespace App\Http\Controllers\admin;

use Closure;
use Validator;
use App\Models\User;
use App\Models\Cities;
use App\Models\Levels;
use App\Models\Orders;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class DistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $this->authorize('distviewAny',User::class);

        $users = User::where('role_as','distributor')->latest()->paginate();

        if(request()->ajax()){
            $users = User::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $users->where(function($query) use ($value){
                    $query->where('id',$value)
                    ->orWhere('name','LIKE',"%{$value}%")
                    ->orWhere('email','LIKE',"%{$value}%")
                    ->orWhere('phone','LIKE',"%{$value}%");
                });
            }
          
            $users = $users->where('role_as','distributor')->latest()->paginate();
            if ($users->count() > 0) {
                $msg = AdminPanel::users_table($users);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }

        return view('admin.distributor.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $this->authorize('distcreate',User::class);
        $cities = Cities::latest()->get();
        return view('admin.distributor.create',compact('cities')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'email'=>'required|unique:users,email',
            'password'=>'required',
            'phone'=>'required',
            'commission'=>'required|numeric|min:0'

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $request->merge(['role_as' => 'distributor']);
            $user = User::create($request->all());
            if ($user) {
                $user->markEmailAsVerified();
                return response()->json(['msg' => 'success', 'message' => 'good']);
            }
            return response()->json(['msg' => 'warning', 'message' => 'Data Gagal']);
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

    public function edit(Request $request,string $id)
    {
        $user = User::where('role_as','distributor')->findOrFail($id);
        $this->authorize('distupdate',$user);
        
        $levels = Levels::all();
        $cities = Cities::latest()->get();
        if ($request->has('filer_search') && !empty($request->filer_search)) {
            $value = $request->filer_search;
                $orders = Orders::where(function($query) use ($value){
                    return $query->where('id','=',$value)
                            ->orWhereHas('user', function ($q) use ($value) {
                                $q->where('name', 'LIKE', '%'.$value. '%');
                            });
                })
                ->where('status','completed')
                ->WhereHas('user', function ($query) use ($user) {
                    $query->where('distributor', $user->id);
                })
                ->latest()->paginate();
        }else{
            $orders = Orders::where('status','completed')
            ->WhereHas('user', function ($query) use ($user) {
                $query->where('distributor', $user->id);
            })->latest()->paginate();
        }
        
        if ($user) {
            return view('admin.distributor.edit',compact('user','orders','cities','levels'));
        }
        return redirect()->route('admin.distributor.index');
    }
    /**
     * Update the specified resource in storage.
     */ 
    public function update(Request $request, string $id)
    {
        $user = User::find($id);
        $this->authorize('distupdate',$user);
        $validator = Validator::make($request->all(), [
            'name'=>'required',
            'email'=>"required|unique:users,email,$user->id",
            'earning_admin_value' => [
                function (string $attribute, mixed $value, Closure $fail) use($request) {
                    if ($request->earningSystem == 'on' && empty($value) ) {
                        $fail('يرجى إدخال نسبة ربح الإدارة');
                    }elseif($request->earningSystem != 'on'){
                        $request->merge(['earning_admin_value' => 0]);
                    }
                },
            ],

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            if (!isset($request->status)) {
                $request->merge(['status' => 'inactive']);
            } 
            if ($request->email_auth != 'on') {
                $request->merge(['email_auth' => 'off']);
            }
            if ($request->earningSystem != 'on') {
                $request->merge(['earningSystem' => 'off']);
            }
            if ($request->verifedemail == 'on') {
                if (!$user->hasVerifiedEmail()) {
                    $user->markEmailAsVerified();
                }
            }else{
                $user->unverify();
            } 
            if ($request->enable_list != 'on') {
                $request->merge(['enable_list' => 'off']);
            }
            $update = $user->update($request->except('password'));
            if($request->password != null){
               DB::table('sessions')->where('user_id',$user->id)->delete();
                $user->update([
                    'password'=>Hash::make($request->password),    
                    'remember_token' => null           
                ]); 
            } 
            if ($update) {
                return response()->json(['msg' => 'success', 'message' => 'good']);
            }
            return response()->json(['msg' => 'warning', 'message' => 'Data Gagal']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        $this->authorize('distdelete',$user);
        if ($user) {
          
            $user->delete();

            return redirect('/admin/distributor')->with('success','تم حدف الوكيل');
        }
        return redirect()->route('admin.distributor.index');
    }
   
}
