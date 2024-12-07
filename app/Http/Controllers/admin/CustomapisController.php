<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Http\Controllers\Controller;
use App\Models\ApiSyncLogs;
use App\Models\CustomApis;
use Illuminate\Http\Request;

class CustomapisController extends Controller
{
      /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',CustomApis::class);
        $providers = CustomApis::latest()->get();
        return view('admin.apiproviderss.customapis.index',compact('providers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create',CustomApis::class);
        return view('admin.apiproviderss.customapis.create');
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
        
             $smmprovider = CustomApis::create([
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
        $smmprovider = CustomApis::find($id);
        $this->authorize('update',$smmprovider);
        $provider_array = ['smshub','smsactivate'];
        if ($smmprovider) {
            return view('admin.apiproviderss.customapis.edit',compact('smmprovider','provider_array'));
        }
        return redirect()->route('admin.custom-apis.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $smmprovider = CustomApis::find($id);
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
     
    }
    public function apis_sync_logs(){
        $apisynclogs = ApiSyncLogs::latest()->get();
        return view ('admin.apiproviderss.logs',compact('apisynclogs'));
    }
}
