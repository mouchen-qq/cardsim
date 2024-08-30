<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\User;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;
use App\Models\ChargeBalance;
use App\Notifications\PlusCharge;
use App\Notifications\MinusCharge;
use App\Http\Controllers\Controller;

class ChargeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $this->authorize('view-any',ChargeBalance::class);

        $users = User::all();
    
        $charge = ChargeBalance::latest()->paginate();

        if(request()->ajax()){
            $charge = ChargeBalance::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $charge->where('tracking', 'LIKE', '%'.$value. '%')
                ->orWhereHas('user', function ($query) use ($value) {
                    $query->where('name', 'LIKE', '%'.$value. '%');
                });
            }
            $charge = $charge->latest()->paginate();
            if ($charge->count() > 0) {
                $msg = AdminPanel::charge_table($charge);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }


        return view('admin.charge.index',compact('charge','users'));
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

            'user_id'=>'required',
            'amount'=>'required|numeric|gt:0',
            'type'=>'required'

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $user = User::find($request->user_id);
            $prevbalance = $user->balance;
            if ($request->type == 'add') {
                $newbalance = $prevbalance + $request->amount;
                $action = 'addsolde';
                
            }else{
                if ($prevbalance < $request->amount) {
                    return response()->json(['msg' => 'danger', 'message' => 'لايوجد رصيد كافي عند المستخدم']);
                }
                $newbalance = $prevbalance - $request->amount;
                $action = 'substractsolde';
            }
            $user->update(['balance' => $newbalance]);
            
            $request->merge([
                'prevbalance' => $prevbalance,
                'new_balance' => $newbalance
            ]);
       
            $request->merge(['tracking' => generate_charge_tracking()]);
            $charge = ChargeBalance::create($request->all());

            if ($charge) {
                $data = (object) [
                    'user_id' => $user->id,
                    'amount' => $request->amount,
                    'prevbalnce' => $prevbalance,
                    'newbalance' => $newbalance,
                    'action_id' => $charge->tracking,
                    'action' => $action
                ];
                create_user_log($data); 
                if ($request->type == 'add') {
                    $user->notify(new PlusCharge($charge));
                }else{
                    $user->notify(new MinusCharge($charge));
                }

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
