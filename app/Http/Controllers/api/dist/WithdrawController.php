<?php

namespace App\Http\Controllers\api\dist;

use Validator;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Withdrawals;
use Illuminate\Support\Facades\Hash;

class WithdrawController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) 
    {

        $user = $request->user();
        $withdraws = Withdrawals::Query(); 

        $withdraws->where('user_id',$user->id);


        $search = $request->search;
        if ($search) {
            $withdraws->where(function($query) use ($search){
                $query->Where('tracking','like','%'.$search. '%');
            });
        }

        $perPage = $request->perPage ?? 12;

        $withdraws = $withdraws->latest()->paginate($perPage);

        $data = $withdraws->map(function ($withdraw) {

            return [
                'id' => $withdraw->id,
                'tracking' => $withdraw->tracking,
                'amount' => $withdraw->amount,
                'status' => $withdraw->status,
                'prev_balance' => $withdraw->prev_balance,
                'new_balance' => $withdraw->new_balance,
                'notes' => $withdraw->notes,
                'created_at' => $withdraw->created_at->format('Y-m-d H:i:s')
            ];
    });
   
        return [
            'status' => $withdraws->total() > 0 ? true : false,
            'total' => $withdraws->total(),
            'data' => $data,
            'current_page' => $withdraws->currentPage(),
            'last_page' => $withdraws->lastPage(),
            'per_page' => $withdraws->perPage(),
            'from' => $withdraws->firstItem(),
            'to' => $withdraws->lastItem(),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create(Request $request)
    {
        $user = $request->user();

        $min = get_setting('min_withdrawals');
        $request->validate([
            'amount'=>"required|numeric|min:$min",
        ]);
        $profits = $user->dist_profit;
        if ($request->amount > $profits) {

            $ret['status'] = false;

            $ret['message'] = 'You don\'t have this amount';
            $ret['message_ar'] = 'لايوجد لديك هدا المبلغ';
            
            return response()->json($ret);
        }
        $withdraws = Withdrawals::create([
            'user_id' => $user->id,
            'tracking' => generate_withdrawals_tracking(),
            'amount' => $request->amount,
            'prev_balance' => $user->dist_profit,
            'new_balance' => ($user->dist_profit - $request->amount),
            'notes' => $request->notes,
            'status' => 'waiting',
        ]);
        $user->update([
            'dist_profit' => $user->dist_profit - $request->amount,
        ]);
     
        if ($withdraws) {

            $ret['status'] = true;
            $ret['message'] = 'Withdrawal request has been sent';
            $ret['message_ar'] = 'تم إرسال طلب السحب';
            
            return response()->json($ret);
        }
            $ret['status'] = false;

            $ret['message'] = 'Something wrong, please contact support';
            $ret['message_ar'] = 'حصل خطأ ما يرجى مراسلة الدعم';
            
            return response()->json($ret);
    }



}
