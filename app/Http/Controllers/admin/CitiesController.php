<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\Cities;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',Cities::class);
        $cities = Cities::latest()->get();
        return view('admin.cities.index',compact('cities'));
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

            'name'=>'required',
 
        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
         
            $cities = Cities::create($request->all());
            if ($cities) {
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
        $city = Cities::findOrFail($id);
        $this->authorize('update',$city);
        if ($city) {
            return view('admin.cities.edit',compact('city'));
        }
        return redirect()->route('admin.cities.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $city = Cities::find($id);
        if ($city) {
            $validator = Validator::make($request->all(), [

                'name'=>'required',
    
            ]);
            if ($validator->fails()) {
    
                $msg = '';
    
                $msg = $validator->errors();
    
                $ret['msg'] = 'warning';
    
                $ret['message'] = $msg;
                
                return response()->json($ret);
    
            }else{
             
                $city->update($request->all());
                if ($city) {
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
        $notes = Cities::find($id);
        $this->authorize('update',$notes);
        if ($notes) {
            $notes->delete();

            return redirect('/admin/cities')->with('success','تم حدف المنطقة');
        }
        return redirect()->route('admin.cities.index');
    }
}
