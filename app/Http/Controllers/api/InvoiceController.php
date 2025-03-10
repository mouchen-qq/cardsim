<?php

namespace App\Http\Controllers\api;

use Validator;
use App\Models\Currency;
use App\Models\PaymentMethods;
use App\Models\Transactions;
use App\Models\Vouchers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{ 
    public function index(Request $request){
        
        $user = $request->user();
        $transactions = Transactions::Query(); 

        $transactions->where('user_id', $user->id);


        $search = $request->search;
        if ($search) {
            $transactions->where(function($query) use ($search){
                $query->Where('id','like','%'.$search. '%')
                ->orWhere('tracking','like','%'.$search. '%');
            });
        }

        $perPage = $request->perPage ?? 12;

        $transactions = $transactions->latest()->paginate($perPage);

        $data = $transactions->map(function ($transaction) {

            return [
                'id' => $transaction->id,
                'tracking' => $transaction->tracking,
                'payment' => $transaction->payment->name ?? '',
                'amount' => $transaction->amount,
                'tax' => $transaction->taxes,
                'total' => $transaction->total,
                'image' => $transaction->image_url,
                'status' => $transaction->status,
                'notes' => $transaction->notes,
                'reason' => $transaction->status == 'reject' ? $transaction->reason : '',
                'created_at' => $transaction->created_at->format('Y-m-d H:i:s')
            ];
    });
   
        return [
            'status' => $transactions->total() > 0 ? true : false,
            'total' => $transactions->total(),
            'data' => $data,
            'current_page' => $transactions->currentPage(),
            'last_page' => $transactions->lastPage(),
            'per_page' => $transactions->perPage(),
            'from' => $transactions->firstItem(),
            'to' => $transactions->lastItem(),
        ];
        
    }

    public function payment_methods(){

        $payments = PaymentMethods::where('status','active')->latest()->get();

        $data = $payments->map(function ($payment) {

            return [
                'id' => $payment->id,
                'name' => $payment->name,
                'details' => $payment->value,
                'notes' => $payment->description,
                'tax' => $payment->comission,
                'image' => $payment->image_url,
            ];
        });
        if (count($data) > 0) {
            return response()->json([
                'status' => true,
                'data' => $data
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'no payment method found' 
            ]);
        }

    }
    public function currencies(){

        $currencies = Currency::latest()->get();

        $data = $currencies->map(function ($currency) {

            return [
                'id' => $currency->id,
                'name' => $currency->name,
                'short' => $currency->short,
                'code' => $currency->code,
                'exchange_rate' => $currency->exchange_rate
            ];
        });
        if (count($data->values()) > 0) {
            return response()->json([
                'status' => true,
                'data' => $data
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'no payment method found' 
            ]);
        }

    }
    public function submit_transaction(Request $request){

        $request->validate([
            'payment_id' => 'required|numeric',
            'currency_id' => 'required|numeric',
            'amount' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $user = $request->user();

        $currency = Currency::find($request->currency_id);

        $bank = PaymentMethods::find($request->payment_id);

        $amount = $request->amount;

        if ($bank && $currency) {
            $amount = $request->amount;
            
            
            $taxes = $bank->comission;

            $received = (float)$amount - (((float)$amount * (float)$taxes)/100);

            $usdprice = (float)$received / (float)$currency->exchange_rate;

            $received = num_s($usdprice);

        
            $filename = '';
            if ($request->hasFile('image')) {
        
                $file = $request->file('image');
                $ext = $file->getClientOriginalExtension();
                $filename = time() . '.' . $ext;
                $file->move('factures/', $filename);
                
            }
            $trans = Transactions::create([
                'user_id' => $user->id,
                'payment_id' => $bank->id,
                'tracking' => generate_invoice_tracking(),
                'currency' => $currency->id,
                'amount' => $amount,
                'taxes' => (((float)$amount * (float)$taxes)/100),
                'total' => $received,
                'image' => $filename,
                'notes' => $request->notes,
                'status' => 'pending',
            ]);
          
            return response()->json([
                'status' => true,
                'message' => 'Transaction Created Successfully',
                'message_ar' =>  'تم إرسال طلبك بنجاح',
            ]);
            
        }
        return response()->json([
            'status' => false,
            'message' => 'something wrong, please try again',
            'message_ar' => 'حصل خطأ ما يرجى المحاولة مرة اخرى',
        ]);
        

    } 

    public function voucher_charge(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        Log::info($request->code);

        $card = Vouchers::where('code',$request->code)->where('status','new')->first();
        $user = $request->user();

        if ($card) {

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
                'action_id' => '',
                'action' => 'byvoucher'
            ];
            create_user_log($data);

            
            return response()->json([
                'status' => true,
                'message' => 'Balance charged successfully',
                'message_ar' => 'تم تعبئة الرصيد',
            ]);
        }
            
        return response()->json([
            'status' => false,
            'message' => 'invalid code',
            'message_ar' => 'قسيمة غير صالحة',
        ]);

    
    }

}
