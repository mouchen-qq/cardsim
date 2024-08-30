<?php

namespace App\Http\Controllers\dist;

use Validator;
use App\Models\Vouchers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class VouchersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {

        $all = Vouchers::where('buyer_id',Auth::id())->where('type','dist')->count();
        $used = Vouchers::where('buyer_id',Auth::id())->where('type','dist')->where('status','used')->count();
        $notused = Vouchers::where('buyer_id',Auth::id())->where('type','dist')->where('status','new')->count();

        $vouchers = Vouchers::where('buyer_id',Auth::id())->where('type','dist')->latest()->paginate();
        if(request()->ajax()){
            $value = $request->search;
            $vouchers = Vouchers::query();
            $vouchers->where('buyer_id','=',Auth::id())->where('type','dist');
            $vouchers->where(function($query) use ($value){
                $query->Where('code','like','%'.$value. '%');
            });
            
            $vouchers = $vouchers->latest()->paginate();

            if ($vouchers->count() > 0) {

                $msg = View::make('dist.tables.vouchers',['vouchers' => $vouchers])->render();
            
                $ret['msg'] = 'success';

                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');

                return response()->json($ret);
            }
            $ret['msg'] = 'warning';

            $ret['message'] = 'error';
            
            return response()->json($ret);
        }
        return view('dist.vouchers',compact('vouchers','all','used','notused'));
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

            $msg = $validator->errors()->first();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg; 
            
            return response()->json($ret);

        }else{
            $user = Auth::user();
            $total = $request->quantity * $request->amount;
            $balance = $user->balance;
            if ($total > $balance) {

                $ret['msg'] = 'warning';

                $ret['message'] = 'رصيدك غير كافي';
                
                return response()->json($ret);
            }elseif($request->amount < get_setting('min_voucher_amount')){
                $ret['msg'] = 'warning';

                $ret['message'] = 'اقل قيمة '.get_setting('min_voucher_amount');
                
                return response()->json($ret);
            }
            $cards = array();
            $lenght = $request->quantity; 
            for ($i=0; $i < $lenght; $i++) {
                $new_voucher = generate_voucher();
                $voucher = Vouchers::create([
                    'buyer_id' => $user->id,
                    'type' => 'dist',
                    'code' => $new_voucher,
                    'amount' => $request->amount,  
                    'prev_balance' => $balance, 
                    'new_balance' => ($balance - $total), 
                    'status' => 'new'
                ]);
                
            }
            $user->update([
                'balance' => $user->balance - $total,
            ]);
            return response()->json(['msg' => 'success', 'message' => 'تم شراء القسائم']);
            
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
}
