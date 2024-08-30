<?php

namespace App\Http\Controllers\admin;

use Closure;
use Validator;
use App\Models\TempImage;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Helpers\AdminPanel;
use App\Models\PaymentMethods;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Notifications\RejectedDeposit;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Notifications\SuccessfulDeposit;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */ 
   public function index(Request $request)
    {
        $this->authorize('view-any',PaymentMethods::class);
        $payments = PaymentMethods::latest()->paginate();

        if(request()->ajax()){
            $payments = PaymentMethods::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $payments->where(function($query) use ($value){
                    $query->where('name', 'LIKE', '%'.$value. '%');
                });
            }
            $payments = $payments->latest()->paginate();
            if ($payments->count() > 0) {
                $msg = AdminPanel::payment_methods_table($payments);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }

        return view('admin.payments.index',compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create',PaymentMethods::class);
        Session::forget('filename');
        return view('admin.payments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create',PaymentMethods::class);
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
            //get image from session 
            $namefile = Session::get('filename');  
            //update image input
            $request->merge(['image' => $namefile]);
            //check for delete temporary image
            $temporary = TempImage::where('image', $namefile)->first();
    
            if ($temporary) { //if exist

                $path = storage_path() . '/app/files/tmp/' . $temporary->image;
                
                if (File::exists($path)) {

                    Storage::disk('public_factures')->put($temporary->image, File::get($path));
                    
                    File::delete($path);

                    $temporary->delete();

                    $payment = PaymentMethods::create($request->all());

                    Session::forget('filename');
                    
                    return response()->json(['msg' => 'success', 'message' => 'good']);
                }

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
        Session::forget('filename');
        $payment = PaymentMethods::find($id);
        $this->authorize('update',$payment);

        
        if ($payment) {
            return view('admin.payments.edit',compact('payment'));
        }
        return redirect()->route('admin.payments.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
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
            $payment = PaymentMethods::find($id);
          
            //check if isset uploaded image
            $request->merge(['image' => $payment->image]);
            $namefile = Session::get('filename');
            if ($namefile) {
                $request->merge(['image' => $namefile]);
                $temporary = TempImage::where('image', $namefile)->first();

                if ($temporary) { //if exist temp image in database

                    $path = storage_path() . '/app/files/tmp/' . $temporary->image;
                    $oldpath = public_path() . '/factures/' . $payment->image;
                    if (File::exists($path)) {
    
                        Storage::disk('public_factures')->put($temporary->image, File::get($path));
                        
                        File::delete($path);
                        File::delete($oldpath);
    
                        $temporary->delete();
                        
                    }
                    Session::forget('filename');
                }
                
            }
            $update = $payment->update($request->all());
            if ($update) {
                return response()->json(['msg' => 'success', 'message' => 'good']);
            }
            
            return response()->json(['msg' => 'warning', 'message' => 'Data Gagal']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $payment = PaymentMethods::find($id);
        $this->authorize('delete',$payment);
        if ($payment) {
            if ($payment->image) {
                $path = 'assets/factures/'.$payment->image;
                if (File::exists($path)) {
                     File::delete($path);
                }
            }
            $payment->delete();

            return redirect('/admin/payments')->with('success','تم حدف وسيلة الدفع');
        }
        return redirect()->route('admin.payments.index');
    }

    public function request(Request $request)
    {
        $this->authorize('request',PaymentMethods::class);

        $completed = Transactions::where('status','completed')->sum('total');
        $pending = Transactions::where('status','pending')->sum('total');
        $reject = Transactions::where('status','reject')->sum('total');
        $transactions = Transactions::latest()->paginate();

        if(request()->ajax()){
            $transactions = Transactions::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $transactions->where(function($query) use ($value){
                    $query->where('tracking', 'LIKE', '%'.$value. '%')
                    ->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
                });
            }
          
            $transactions = $transactions->latest()->paginate();
            if ($transactions->count() > 0) {
                $msg = AdminPanel::deposit_requests_table($transactions);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }


        return view('admin.payments.requests',compact('transactions','completed','pending','reject'));
    }
    public function complete(Request $request)
    {
        $transactions =  Transactions::find($request->value);
        if ($transactions) {
            if ($transactions->status == 'completed') {
                $msg = 'العملية مكتملة مسبقا';
    
                $ret['msg'] = 'error';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);
            }else{
                $transactions->update(['status' => 'completed']);
                $transactions->user->update(['balance' =>  $transactions->user->balance + $transactions->total]);
                
                $data = (object) [
                    'user_id' => $transactions->user->id,
                    'amount' => $transactions->total,
                    'prevbalnce' => $transactions->user->balance - $transactions->total,
                    'newbalance' => $transactions->user->balance,
                    'action_id' => $transactions->tracking,
                    'action' => 'newdeposit'
                ];
                create_user_log($data);

                $transactions->user->notify(new SuccessfulDeposit($transactions));

                $msg = 'تم قبول العملية';
    
                $ret['msg'] = 'success';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);
            }
        }
        
    }

    public function reject(Request $request)
    {
        //dd($request->reason);
        $transactions =  Transactions::find($request->value);
        if ($transactions) {
            if ($transactions->status == 'reject') {
                $msg = 'العملية مرفوضة مسبقا';
    
                $ret['msg'] = 'error';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);
            }elseif ($transactions->status == 'completed') {
                if ($transactions->user->balance < $transactions->total) {
                    $msg = 'رصيد المستخدم أقل من مبلغ العملية';
    
                    $ret['msg'] = 'error';
            
                    $ret['message'] = $msg;
                
                    return response()->json($ret);
                }
                $transactions->update([
                    'status' => 'reject',
                    'reason' => $request->reason
                ]);
                $transactions->user->update(['balance' =>  $transactions->user->balance - $transactions->total]);
                
                $data = (object) [
                    'user_id' => $transactions->user->id,
                    'amount' => $transactions->total,
                    'prevbalnce' => $transactions->user->balance + $transactions->total,
                    'newbalance' => $transactions->user->balance,
                    'action_id' => $transactions->tracking,
                    'action' => 'canceldeposit'
                ];
                create_user_log($data);

                $transactions->user->notify(new RejectedDeposit($transactions));

                $msg = 'تم رفض العملية وإقتطاع المبلغ';
    
                $ret['msg'] = 'success';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);

            }else{

                $transactions->update([
                    'status' => 'reject',
                    'reason' => $request->reason
                ]);
                $transactions->user->notify(new RejectedDeposit($transactions));
                
                $msg = 'تم رفض العملية';
    
                $ret['msg'] = 'success';
        
                $ret['message'] = $msg;
            
                return response()->json($ret);
            }
        }
        
    }


}
