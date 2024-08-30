<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\Alerts;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AlertsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',Alerts::class);
        $alerts = Alerts::latest()->get();
        return view('admin.alerts.index',compact('alerts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $this->authorize('create',Alerts::class);
        
        return view('admin.alerts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'content'=>'required',
 
        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
         
            $alerts = Alerts::create($request->all());
            if ($alerts) {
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
        $alert = Alerts::findOrFail($id);
        $this->authorize('update',$alert);
        if ($alert) {
            return view('admin.alerts.edit',compact('alert'));
        }
        return redirect()->route('admin.alerts.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $alerts = Alerts::find($id);
        if ($alerts) {
            $validator = Validator::make($request->all(), [

                'content'=>'required',
     
            ]);
            if ($validator->fails()) {
    
                $msg = '';
    
                $msg = $validator->errors();
    
                $ret['msg'] = 'warning';
    
                $ret['message'] = $msg;
                
                return response()->json($ret);
    
            }else{
             
                $alerts->update($request->all());
                if ($alerts) {
                    return response()->json(['msg' => 'success', 'message' => 'good']);
                }
                return response()->json(['msg' => 'warning', 'message' => 'Data Gagal']);
            }
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $alerts = Alerts::find($id);
        $this->authorize('delete',$alerts);
        if ($alerts) {
            $alerts->delete();

            return redirect('/admin/alerts')->with('success','تم حدف التنبيه');
        }
        return redirect()->route('admin.alerts.index');
    }
}
