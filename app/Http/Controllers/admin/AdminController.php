<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\User;
use App\Models\Permissions;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;


class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        
        $this->authorize('view-any',User::class);

        $admins = User::where('role_as','admin')->latest()->paginate();


        if(request()->ajax()){
            $admins = User::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $admins->where(function($query) use ($value){
                    $query->where('id',$value)
                    ->orWhere('name','LIKE',"%{$value}%");
                });
            }
          
            $admins = $admins->where('role_as','admin')->latest()->paginate();
            if ($admins->count() > 0) {
                $msg = AdminPanel::admins_table($admins);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }
        return view('admin.admin.index',compact('admins'));
    }

    /**
     * Show the form for creating a new resource. 
     */
    public function create()
    {
        $this->authorize('create',User::class);
        $permissions = Permissions::latest()->get();
        return view('admin.admin.create',compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'email'=>'required|unique:users,email',
            'password'=>'required'

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $request->merge(['role_as' => 'admin']);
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admin = User::where('role_as','admin')->findOrFail($id);
        $this->authorize('update',$admin);
        if ($admin) {
            $permissions = Permissions::latest()->get();
            return view('admin.admin.edit',compact('admin','permissions'));
        }
        return redirect()->route('admin.users.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);
        $this->authorize('update',$user);
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'email'=>"required|unique:users,email,$user->id",

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $update = $user->update($request->except('password'));
            if($request->password != null){
                $user->update([
                    'password'=>Hash::make($request->password),                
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
        
        $this->authorize('delete',$user);
        
        if ($user) {
          
            $user->delete();

            return redirect('/admin/admins')->with('success','تم حدف الأدمن');
        }
        return redirect()->route('admin.users.index');
    }
    
     public function change_data_status(Request $request)
    {
        $model_name = $request->model;

        $model_name::where('id',$request->id)->update([
            'status' => $request->type
        ]);
    }
    public function sort_items(Request $request)
    {
        if (!empty($request->value)) {
            $model_name = $request->modal;
            foreach ($request->value as $key => $value) {
                $model_name::where('id',$value)->update([
                    'sortby' => $key
                ]);
            }
            return 'good';
        }

        return 'not';
    }
}
