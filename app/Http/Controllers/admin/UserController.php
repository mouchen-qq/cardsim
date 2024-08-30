<?php

namespace App\Http\Controllers\admin;

use Validator;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Cities;
use App\Models\Levels;
use App\Models\AuthLog;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * Customer Controller
     */
   public function index(Request $request)
    {
        $this->authorize('userviewAny',User::class);

        $all = User::where('role_as','customer')->count();
        $active = User::where('role_as','customer')->where('status','active')->count();
        $inactive = User::where('role_as','customer')->where('status','inactive')->count();
        $users = User::where('role_as','customer')->latest()->get();
        
        $users = User::where('role_as','customer')->latest()->paginate();
        if(request()->ajax()){
            $users = User::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $users->where(function($query) use ($value){
                    $query->where('id',$value)
                    ->orWhere('name','LIKE',"%{$value}%")
                    ->orWhere('email','LIKE',"%{$value}%")
                    ->orWhere('phone',$value);
                });
            }
          
            $users = $users->where('role_as','customer')->latest()->paginate();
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

        return view('admin.users.index',compact('users','all','active','inactive'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('usercreate',User::class);
        $cities = Cities::latest()->get();
        $dist = User::where('role_as','distributor')->latest()->get();
        return view('admin.users.create',compact('dist','cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required|unique:users,name',
            'email'=>'required|unique:users,email',
            'password'=>'required',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $request->merge(['role_as' => 'customer']);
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
    public function edit(string $id)
    {
        $dist = User::where('role_as','distributor')->latest()->get();
        $user = User::where('role_as','customer')->findOrFail($id);
        $cities = Cities::latest()->get();
        $levels = Levels::all();

        $this->authorize('userupdate',$user);


        if ($user) {
            return view('admin.users.edit',compact('user','dist','cities','levels'));
        }
        return redirect()->route('admin.users.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $user = User::find($id);
        $this->authorize('userupdate',$user);
        $validator = Validator::make($request->all(), [

            'name'=>"required|unique:users,name,$user->id",
            'email'=>"required|unique:users,email,$user->id",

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
            if ($request->verifedemail == 'on') {
                if (!$user->hasVerifiedEmail()) {
                    $user->markEmailAsVerified();
                }
            }else{
                $user->unverify();
            } 
            $update = $user->update($request->except('password','image'));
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
        $this->authorize('userdelete',$user);
        if ($user) {
          
            $user->delete();

            return redirect('/admin/users')->with('success','تم حدف المستخدم');
        }
        return redirect()->route('admin.users.index');
    }
    public function users_last_login(Request $request)
    {
        $this->authorize('lastlogin',User::class);

        $authlogs = AuthLog::query();
        $empty_filter =false;
        if ($request->has('filer_search')) {
            $value = $request->filer_search;
            if (!empty($value)) {
                $authlogs->where('ip_address',$value)
                    ->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
            }
        }

        $authlogs = $authlogs->orderByDesc('login_at')->paginate();

        return view('admin.users.authlogs',compact('authlogs'));
    }
    public function users_inactive(Request $request)
    {
        $this->authorize('offlineusers',User::class);
        $inactive = User::where('lastSeen','<=',Carbon::now()->subDay(15))->get();

        return view('admin.users.inactive',compact('inactive'));
    }
    public function destmage(Request $request, $id)
    {
        $user = User::find($id);
     
        $path = public_path() . '/profiles/' . $user->image;

     
        if (File::exists($path)) {
            File::delete($path);

           
        }
        $user->update([
            'image' => ''
        ]);

        return 'success';
    }
}
