<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\Currency;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CurrencyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',Currency::class);
        $currency = Currency::latest()->get();
        return view('admin.currency.index',compact('currency'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'short'=>'required',
            'code'=>'required',
            'exchange_rate'=>'required',
 
        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
         
            $currency = Currency::create($request->all());
            if ($currency) {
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
        $currency = Currency::findOrFail($id);
        $this->authorize('update',$currency);
        if ($currency) {
            return view('admin.currency.edit',compact('currency'));
        }
        return redirect()->route('admin.currency.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $currency = Currency::find($id);
        if ($currency) {
            $validator = Validator::make($request->all(), [

                'name'=>'required',
                'short'=>'required',
                'code'=>'required',
                'exchange_rate'=>'required',
     
            ]);
            if ($validator->fails()) {
    
                $msg = '';
    
                $msg = $validator->errors();
    
                $ret['msg'] = 'warning';
    
                $ret['message'] = $msg;
                
                return response()->json($ret);
    
            }else{
             
                $currency->update($request->all());
                if ($currency) {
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
        $currency = Currency::find($id);
        $this->authorize('delete',$currency);
        if ($currency) {
            $currency->delete();

            return redirect('/admin/currency')->with('success','تم حدف العملة');
        }
        return redirect()->route('admin.currency.index');
    }
}
