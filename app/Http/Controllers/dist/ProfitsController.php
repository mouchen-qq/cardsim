<?php

namespace App\Http\Controllers\dist;

use Validator;
use App\Models\Orders;
use App\Models\Withdrawals;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class ProfitsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $orders = Orders::where('status','completed')
        ->WhereHas('user', function ($query) use ($user) {
            $query->where('distributor', $user->id);
        })->latest()->paginate(5);
        $withdrawals = Withdrawals::where('user_id',$user->id)->latest()->paginate(5);
        $witingwtd = Withdrawals::where('user_id',$user->id)->where('status','waiting')->sum('amount');
       // dd($sorted);
       if(request()->ajax()){
        $value = $request->search;
        $withdrawals = withdrawals::query();
        $withdrawals->where('user_id','=',$user->id);
        $withdrawals->where(function($query) use ($value){
            $query->Where('tracking','like','%'.$value. '%');
        });
        
        $withdrawals = $withdrawals->latest()->paginate(5);

        if ($withdrawals->count() > 0) {

            $msg = View::make('dist.tables.profits',['withdrawals' => $withdrawals])->render();
        
            $ret['msg'] = 'success';

            $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');

            return response()->json($ret);
        }
        $ret['msg'] = 'warning';

        $ret['message'] = 'error';
        
        return response()->json($ret);
    }

        return view('dist.profits',compact('user','orders','withdrawals','witingwtd'));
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
        $min = get_setting('min_withdrawals');
        $validator = Validator::make($request->all(), [

            'amount'=>"required|numeric|min:$min",

        ]);
        if ($validator->errors()->has('amount')) {

            $msg = '';

            $msg = 'أقل مبلغ للسحب' . ' ' . $min . currency();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $user = Auth::user();
            
            $profits = $user->dist_profit;
            if ($request->amount > $profits) {

                $ret['msg'] = 'warning';

                $ret['message'] = 'لايوجد لديك هدا المبلغ';
                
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

            return response()->json(['msg' => 'success', 'message' => 'تم إراسل طلب السحب']);
            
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


    public function operations(Request $request)
    {
        $user = Auth::user();
        $orders = Orders::where('status','completed')
        ->WhereHas('user', function ($query) use ($user) {
            $query->where('distributor', $user->id);
        })->latest()->paginate(5);
        $witingwtd = Withdrawals::where('user_id',$user->id)->where('status','waiting')->sum('amount');
        $orders = Orders::where('status','completed')
        ->WhereHas('user', function ($query) use ($user) {
            $query->where('distributor', $user->id);
        })->latest()->paginate(5);

        if(request()->ajax()){
            $value = $request->search;
            $operations = Orders::query();
            $operations->where('status','=','completed')
                    ->WhereHas('user', function ($query) use ($user) {
                        $query->where('distributor', $user->id);
                    });
            $operations->where(function($query) use ($value){
                $query->Where('id','like','%'.$value. '%')
                        ->orWhereHas('user', function ($query) use ($value) {
                            $query->where('name', 'LIKE', "%{$value}%");
                        })
                        ->orWhereHas('product', function ($query) use ($value) {
                            $query->where('name', 'LIKE', "%{$value}%");
                        });
            });
            
            $operations = $operations->latest()->paginate(5);
    
            if ($operations->count() > 0) {
    
                $msg = View::make('dist.tables.operations',['orders' => $operations])->render();
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }

        return view('dist.operations',compact('user','orders','witingwtd'));
    }
}
