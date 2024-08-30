<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\Vouchers;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VouchersController extends Controller // FAST SCRIPT VOUCHERS NEED CUSTOMISE IN V2.0
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $this->authorize('view-any',Vouchers::class);
     
        $vouchers = Vouchers::where('type','admin')->latest()->paginate();
        if(request()->ajax()){
            $vouchers = Vouchers::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $vouchers->where(function($query) use ($value){
                    $query->where('code',$value)
                    ->orWhere('created_at',$value)
                    ->orWhereHas('dist', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    })
                    ->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
                });
              
            }
            if (!empty($request->status) && $request->status != 'all') {
                $value = $request->status;
                if ($value == 'buyed') {
                    $vouchers->where('type','dist');
                }else{
                    $vouchers->where('type','admin')->where('status',$value);
                }
                
            }else{
                $vouchers->where('type','admin');
            }
          
            $vouchers = $vouchers->latest()->paginate();
            if ($vouchers->count() > 0) {
                $msg = AdminPanel::vouchers_table($vouchers);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }
        $all = Vouchers::where('type','admin')->count();
        $used = Vouchers::where('status','used')->where('type','admin')->count();
        $notused = Vouchers::where('status','new')->where('type','admin')->count();
        $purshased = Vouchers::where('type','dist')->count();
        
        $total_admin = Vouchers::where('type','admin')->whereBetween('created_at', [now()->startOfDay(),now()->endOfDay()])->sum('amount');
    
        $total_dist = Vouchers::where('type','dist')->whereBetween('created_at', [now()->startOfDay(),now()->endOfDay()])->sum('amount');

        return view('admin.vouchers.index',compact('vouchers','all','used','notused','purshased','total_admin','total_dist'));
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

            'amount'=>'required|numeric|gt:0',
            'quantity'=>'required|numeric|gt:0'

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $cards = array();
            $lenght = $request->quantity; 
            for ($i=0; $i < $lenght; $i++) {
                $new_voucher = generate_voucher();
                $voucher = Vouchers::create([
                    'type' => 'admin',
                    'code' => $new_voucher,
                    'amount' => $request->amount,
                    'status' => 'new'
                ]);
                
            }
        
            return response()->json(['msg' => 'success', 'message' => 'good']);
            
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function new(Request $request)
    {
        $this->authorize('view-any',Vouchers::class);
        $vouchers = Vouchers::query()->where('status','new')->where('type','admin');
        $empty_filter =false;
        if ($request->has('filer_search')) {
            $value = $request->filer_search;
            if (!empty($value)) {
                $vouchers->where('code',$value)
                    ->orWhere('created_at',$value)
                    ->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
            }
            
            
        }
        $vouchers = $vouchers->latest()->paginate();
        $all = Vouchers::where('type','admin')->count();
        $used = Vouchers::where('status','used')->where('type','admin')->count();
        $notused = Vouchers::where('status','new')->where('type','admin')->count();
        $purshased = Vouchers::where('type','dist')->count();
        
        return view('admin.vouchers.new',compact('vouchers','all','used','notused','purshased'));
    }
    public function sold(Request $request)
    {
        $this->authorize('view-any',Vouchers::class);
        $vouchers = Vouchers::query()->where('status','used')->where('type','admin');
        $empty_filter =false;
        if ($request->has('filer_search')) {
            $value = $request->filer_search;
            if (!empty($value)) {
                $vouchers->where('code',$value)
                    ->orWhere('created_at',$value)
                    ->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
            }
            
            
        }
        $vouchers = $vouchers->latest()->paginate();
        $all = Vouchers::where('type','admin')->count();
        $used = Vouchers::where('status','used')->where('type','admin')->count();
        $notused = Vouchers::where('status','new')->where('type','admin')->count();
        $purshased = Vouchers::where('type','dist')->count();
        
        return view('admin.vouchers.sold',compact('vouchers','all','used','notused','purshased'));
    }
    public function purshased(Request $request)
    {
        $this->authorize('view-any',Vouchers::class);
        $vouchers = Vouchers::query()->where('type','dist');
        $empty_filter =false;
        if ($request->has('filer_search')) {
            $value = $request->filer_search;
            if (!empty($value)) {
                $vouchers->where('code',$value)
                    ->orWhere('created_at',$value)
                    ->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
            }
            
            
        }
        $vouchers = $vouchers->latest()->paginate();
        $all = Vouchers::where('type','admin')->count();
        $used = Vouchers::where('status','used')->where('type','admin')->count();
        $notused = Vouchers::where('status','new')->where('type','admin')->count();
        $purshased = Vouchers::where('type','dist')->count();
        
        return view('admin.vouchers.purshased',compact('vouchers','all','used','notused','purshased'));
    }
}
