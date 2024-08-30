<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawals;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;

class WithdrawalsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view-any',Withdrawals::class);

       
        $completed = Withdrawals::where('status','completed')->sum('amount');
        $pending = Withdrawals::where('status','waiting')->sum('amount');
        $reject = Withdrawals::where('status','rejected')->sum('amount');
        $withdrawals = Withdrawals::latest()->paginate();

        if(request()->ajax()){
            $withdrawals = Withdrawals::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $withdrawals->where(function($query) use ($value){
                    $query->where('tracking', 'LIKE', '%'.$value. '%')
                    ->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
                });
            }
          
            $withdrawals = $withdrawals->latest()->paginate();
            if ($withdrawals->count() > 0) {
                $msg = AdminPanel::withdraws_requests_table($withdrawals);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }

        return view('admin.withdrawals.index',compact('withdrawals','completed','pending','reject'));
    }

    public function complete(Request $request)
    {
        $Withdrawals =  Withdrawals::find($request->value);
        if ($Withdrawals) {
            if ($Withdrawals->status == 'completed') {
                $msg = 'العملية مكتملة مسبقا';
    
                $ret['msg'] = 'error';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);
            }else{
                $Withdrawals->update(['status' => 'completed']);
                $Withdrawals->user->update(['balance' =>  $Withdrawals->user->balance + $Withdrawals->amount]);
                
               /* $data = (object) [
                    'user_id' => $Withdrawals->user->id,
                    'amount' => $transactions->total,
                    'prevbalnce' => $transactions->user->balance - $transactions->total,
                    'newbalance' => $transactions->user->balance,
                    'action_id' => $transactions->tracking,
                    'action' => 'newdeposit'
                ];
                create_user_log($data);

                $transactions->user->notify(new SuccessfulDeposit($transactions));*/

                $msg = 'تم تحويل الرصيد';
    
                $ret['msg'] = 'success';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);
            }
        }
        
    }

    public function reject(Request $request)
    {
      
        $Withdrawals =  Withdrawals::find($request->value);
        if ($Withdrawals) {
            if ($Withdrawals->status == 'rejected') {
                $msg = 'العملية مرفوضة مسبقا';
    
                $ret['msg'] = 'error';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);
            }else{
                $Withdrawals->update(['status' => 'rejected']);
                $Withdrawals->user->update([
                    'dist_profit' => $Withdrawals->user->dist_profit + $Withdrawals->amount,
                ]);
                $msg = 'تم رفض العملية';
    
                $ret['msg'] = 'success';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);
            }
        }
    }
}
