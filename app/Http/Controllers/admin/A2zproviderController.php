<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\A2zproviders;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\apis\a2zproviders\ApiA2zProviders;

class A2zproviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',A2zproviders::class);
        $providers = A2zproviders::latest()->get();
        return view('admin.apiproviders.a2zproviders.index',compact('providers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create',A2zproviders::class);
        return view('admin.apiproviders.a2zproviders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'url'=>'required',
            'token'=>'required',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $smmprovider = A2zproviders::create([
                'name'=>$request->name,
                'url'=>rtrim($request->url,"/"),
                'token'=>$request->token,
                'automatic_every'=>$request->automatic_every,
                'automatic_price_update'=>$request->automatic_every == 'none' ? 'no' : $request->automatic_price_update,
                'automatic_status_update'=>$request->automatic_every == 'none' ? 'no' : $request->automatic_status_update
            ]);
            if ($smmprovider) {
               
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
        $smmprovider = A2zproviders::find($id);
        $this->authorize('update',$smmprovider);
        
        if ($smmprovider) {
            return view('admin.apiproviders.a2zproviders.edit',compact('smmprovider'));
        }
        return redirect()->route('admin.a2zproviders.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $smmprovider = A2zproviders::find($id);
        $this->authorize('update',$smmprovider);

        $validator = Validator::make($request->all(), [

            'url'=>'required',
            'token'=>'required',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            
             $update = $smmprovider->update([
                'url'=>rtrim($request->url,"/"),
                'token'=>$request->token,
                'automatic_every'=>$request->automatic_every,
                'automatic_price_update'=>$request->automatic_every == 'none' ? 'no' : $request->automatic_price_update,
                'automatic_status_update'=>$request->automatic_every == 'none' ? 'no' : $request->automatic_status_update
            ]);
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
        $smmprovider = A2zproviders::find($id);
        $this->authorize('delete',$smmprovider);
        if ($smmprovider) {
            $smmprovider->delete();

            return redirect('/admin/a2zproviders')->with('success','تم حدف مزود الخدمة');
        }
        return redirect()->route('admin.a2zproviders.index');
    }
}
