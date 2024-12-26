<?php

namespace App\Http\Controllers\user;

use Closure;
use Validator;
use App\Models\Vouchers;
use App\Models\TempImage;
use App\Models\UsersLogs;
use App\Helpers\UserPanel;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Models\Currency;
use App\Models\PaymentMethods;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class invoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $payments = PaymentMethods::where('status','active')->latest()->get();
        $transactions = Transactions::where('user_id',Auth::id())->latest()->paginate(8);
        $currencies = Currency::all();
        return view('user.invoices',compact('transactions','payments','currencies'));
    }
    public function invoices_search(Request $request)
    {   
        $value = $request->search;
        $transactions = Transactions::query();
        $transactions->where('user_id','=',Auth::id());
        $transactions->where(function($query) use ($value){
            $query->Where('tracking','like','%'.$value. '%')
            ->orWhereHas('payment', function ($query) use ($value) {
                $query->where('name', 'LIKE', '%'.$value. '%');
            });
        });
        
        $transactions = $transactions->latest()->paginate(8);
        if ($transactions->count() > 0) {
            $msg = UserPanel::invoice_details($transactions);

            $ret['msg'] = 'success';

            $ret['message'] = $msg;
            
            return response()->json($ret);
        }
        $ret['msg'] = 'warning';

        $ret['message'] = 'error';
        
        return response()->json($ret);
        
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

            'bank_id' => 'required|numeric',
        ]);
        if ($validator->errors()->has('bank_id')) {

                $msg = 'يرجى إختيار وسيلة الدفع';

                $ret['msg'] = 'payment_error';

                $ret['message'] = $msg;
                
                return response()->json($ret);

        }else{
            
            $bank = PaymentMethods::find($request->bank_id);
            $currency = Currency::find($request->coin_option);
            
            if ($bank && $currency) {
                $user = Auth::user();
                $amount = $request->amount;
                
                
                $taxes = $bank->comission;

                $received = (float)$amount - (((float)$amount * (float)$taxes)/100);

                $usdprice = (float)$received / (float)$currency->exchange_rate;

                $received = num_s($usdprice);

                $namefile = Session::get('filename');  
                if ($namefile) {//if exist temp image in database
                    $temporary = TempImage::where('image', $namefile)->first();
                    $path = storage_path() . '/app/files/tmp/' . $temporary->image;
                    if (File::exists($path)) {
    
                        Storage::disk('public_factures')->put($temporary->image, File::get($path));
                        
                        File::delete($path);
    
                        $temporary->delete();
                        
                    }
                    Session::forget('filename');
                    
                }
                $trans = Transactions::create([
                    'user_id' => Auth::id(),
                    'payment_id' => $bank->id,
                    'tracking' => generate_invoice_tracking(),
                    'currency' => $currency->id,
                    'amount' => $amount,
                    'taxes' => (((float)$amount * (float)$taxes)/100),
                    'total' => $received,
                    'image' => $namefile,
                    'notes' => $request->notes,
                    'status' => 'pending',
                ]);
              
                return response()->json(['msg' => 'success', 'message' => 'تم إرسال طلبك بنجاح']);
            }
            return response()->json(['payment_error' => 'warning', 'message' => 'حدت خطأ ما يرجى إعادة المحاولة']);
      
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
    
    public function payment_details(Request $request)
    {
        $payments = PaymentMethods::find($request->value);
        if ($payments) {
            $data =  UserPanel::payment_method_details($payments);
            return response()->json(['msg' => 'success', 'message' => $data]);
        }
        
        return response()->json(['msg' => 'warning', 'message' => 'notgood']);
    }
    public function invoice_details(Request $request)
    {
        $payments = Transactions::where('user_id',Auth::id())->where('id',$request->value)->first();
        
        if ($payments) {
            $msg = UserPanel::invoice_details($payments);

            $ret['msg'] = 'success';

            $ret['message'] = $msg;
            
            return response()->json($ret);
        }
        $ret['msg'] = 'warning';

        $ret['message'] = 'حصل خطأ ما';
        
        return response()->json($ret);
    }
    public function transactions()
    {
        $transactions = UsersLogs::where('user_id',Auth::id())->latest()->paginate(13);
        return view('user.transactions',compact('transactions'));
    }
    public function check_card(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'card' => 'required',
        ]);
        if ($validator->errors()->has('card')) {

                $msg = 'يرجى ادخال القسيمة';

                $ret['msg'] = 'empty_card';

                $ret['message'] = $msg;
                
                return response()->json($ret);

        }else{
            $card = Vouchers::where('code',$request->card)->where('status','new')->first();

            if ($card) {

                $user = Auth::user();
                $user->update([
                    'balance' => $user->balance + $card->amount,
                ]);
                $card->update([
                    'used_in' => now(),
                    'user_id' => $user->id,
                    'status' => 'used',
                ]);

                $data = (object) [
                    'user_id' => $user->id,
                    'amount' => $card->amount,
                    'prevbalnce' => $user->balance - $card->amount,
                    'newbalance' => $user->balance,
                    'action_id' => $request->card,
                    'action' => 'byvoucher'
                ];
                create_user_log($data);

                $msg = 'تم تعبئة الرصيد';

                $ret['msg'] = 'success';

                $ret['message'] = $msg;
                
                return response()->json($ret);
            }
                $msg = 'قسيمة غير صالحة';

                $ret['msg'] = 'invalid_card';

                $ret['message'] = $msg;
                
                return response()->json($ret);
        }

        
    }

    public function calc_amount(Request $request)
    {
    
        $bank = PaymentMethods::find($request->provider);
        $amount = $request->coin_value;
        $currency = Currency::find($request->coin_option);

        return $this->calculamount($bank,$currency,$amount);
  
    }
    public function calculamount($bank,$currency,$amount)
    {
        $user=Auth::user();
        
        if ($currency && $bank) {
            $taxes = $bank->comission;
            $amount = (float)$amount - (((float)$amount * (float)$taxes)/100);
            $usdprice = $amount / $currency->exchange_rate;
            return num_s($usdprice);
        }else{
            return 0;
        }
    }

    

}
