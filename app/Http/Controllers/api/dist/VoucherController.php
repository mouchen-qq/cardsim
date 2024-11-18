<?php

namespace App\Http\Controllers\api\dist;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Vouchers;
use Illuminate\Support\Facades\Hash;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) 
    {

        $user = $request->user();
        $vouchers = Vouchers::Query(); 

        $vouchers->where('buyer_id',$user->id)->where('type','dist');


        $search = $request->search;
        if ($search) {
            $vouchers->where(function($query) use ($search){
                $query->Where('code','like','%'.$search. '%');
            });
        }

        $perPage = $request->perPage ?? 12;

        $vouchers = $vouchers->latest()->paginate($perPage);

        $data = $vouchers->map(function ($voucher) {

            return [
                'id' => $voucher->id,
                'code' => $voucher->code,
                'amount' => $voucher->amount,
                'prev_balance' => $voucher->prev_balance,
                'new_balance' => $voucher->new_balance,
                'status' => $voucher->status,
                'used_in' => $voucher->used_in,
                'created_at' => $voucher->created_at->format('Y-m-d H:i:s')
            ];
    });
   
        return [
            'status' => $vouchers->total() > 0 ? true : false,
            'total' => $vouchers->total(),
            'total_count' => Vouchers::where('buyer_id',$user->id)->where('type','dist')->count(),
            'used' => Vouchers::where('buyer_id',$user->id)->where('type','dist')->where('status','used')->count(),
            'not_used' => Vouchers::where('buyer_id',$user->id)->where('type','dist')->where('status','new')->count(),
            'data' => $data,
            'current_page' => $vouchers->currentPage(),
            'last_page' => $vouchers->lastPage(),
            'per_page' => $vouchers->perPage(),
            'from' => $vouchers->firstItem(),
            'to' => $vouchers->lastItem(),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'amount'=>"required|numeric|gt:0",
            'quantity'=>"required|numeric|gt:0",
        ]);

        $total = $request->quantity * $request->amount;
        $balance = $user->balance;
        if ($total > $balance) {

            $ret['status'] = false;

            $ret['message'] = 'Balance Is Insufficient';
            $ret['message_ar'] = 'رصيدك غير كافي';
            
            return response()->json($ret);
        }elseif($request->amount < get_setting('min_voucher_amount')){
            $ret['status'] = false;

            $ret['message'] = 'min is '.get_setting('min_voucher_amount');
            $ret['message_ar'] = 'اقل قيمة '.get_setting('min_voucher_amount');
            
            return response()->json($ret);
        }
       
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
     
        

        $ret['status'] = true;
        $ret['message'] = 'cards generated';
        $ret['message_ar'] = 'تم إنشاء القسائم';
        
        return response()->json($ret);
    }



}
