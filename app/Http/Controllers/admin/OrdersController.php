<?php

namespace App\Http\Controllers\admin;

use App\Apis\Helper\ApiTrait;
use App\Models\User;
use App\Models\Orders;
use App\Models\Products;
use App\Models\Settings;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;
use App\Exports\OrdersExport;
use App\Http\Controllers\Controller;
use App\Models\ProductApi;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;

class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
  
        $this->authorize('view-any',Orders::class);
        $orders = Orders::latest()->paginate();
        $products = Products::latest()->get();
        $users = User::where('role_as','customer')->orWhere('role_as','distributor')->latest()->get();
       
        $all = Orders::count();
       
        $processing = Orders::where('status','processing')->count();
        $pending = Orders::where('status','pending')->count();
        $completed = Orders::where('status','completed')->count();
        $reject = Orders::where('status','reject')->count();
             
        return view('admin.orders.index',compact('orders','products','users','all','processing','pending','completed','reject'));
    }
    public function orders_search(Request $request)
    {   
        $this->authorize('view-any',Orders::class);
 
        $orders = Orders::query();
        if ($request->hasAny(['search','datetime','status','user','product'])) {
            $value = $request->search;
            if (!empty($value)) {
                $orders->where(function($query) use ($value){
                    $query->where('id',$value)
                    ->orWhere('tracking','LIKE',"%{$value}%")
                    ->orWhere('custom_field','LIKE',"%{$value}%")
                    ->orWhere('api_orderid',$value)
                    ->orWhereHas('product', function ($query) use ($value) {
                        $query->where('name', 'LIKE', "%{$value}%");
                    })->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', "%{$value}%");
                    });
                });
                
                
            }
            $fil_status = $request->status;
            if (!empty($fil_status)) {
                $orders->whereIn('status',$fil_status);
            }
            $fil_user = $request->user;
            if (!empty($fil_user)) {
                $orders->where('user_id',$fil_user);
            }
            
            $fil_product = $request->product;
            if (!empty($fil_product)) {
                $orders->where('product_id',$fil_product);
            }
            $fil_date = $request->datetime;
            if (!empty($fil_date)) {
                if(strpos($fil_date, ' to ') !== false) {
                    $strArray = explode(' to ',$fil_date);
                    $from = $strArray[0];
                    $to = $strArray[1];
                  } else {
                    $from = $fil_date;
                    $to = $fil_date;
                  }
                

                $orders->whereBetween('created_at', [$from, $to]);
            }
            
        }
        $orders = $orders->latest()->paginate();

        $status_data['all'] = Orders::all()->count();
        $status_data['processing'] = Orders::where('status','processing')->count();
        $status_data['pending'] = Orders::where('status','pending')->count();
        $status_data['completed'] = Orders::where('status','completed')->count();
        $status_data['reject'] = Orders::where('status','reject')->count();

        if ($orders->count() > 0) {
            $msg = AdminPanel::order_details($orders);
        
            $ret['msg'] = 'success';

            $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');

            $ret['status'] = $status_data;
            
            return response()->json($ret);
        }
        $ret['msg'] = 'warning';

        $ret['message'] = 'error';
        
        return response()->json($ret);
        
    }
    public function orders_others(Request $request,string $id)
    {
        $this->authorize('view-any',Orders::class);
        $orders = Orders::query();
        $empty_filter =false;
        if ($request->hasAny(['filer_search','filer_date','status'])) {
            $value = $request->filer_search;
            if (!empty($value)) {
                $orders->where('id',$value)
                    ->orWhere('custom_field',$value)
                    ->orWhere('api_orderid',$value)
                    ->orWhereHas('product', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    })->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
            }            
        }
        $orders = $orders->where('status',$id)->latest()->paginate();

        $all = Orders::all()->count();
        $processing = Orders::where('status','processing')->count();
        $pending = Orders::where('status','pending')->count();
        $completed = Orders::where('status','completed')->count();
        $reject = Orders::where('status','reject')->count();


        return view('admin.orders.others',compact('orders','empty_filter','all','processing','pending','completed','reject'));
    }
    public function complete(Request $request)
    {
        $order = Orders::find($request->value);
        
        return order_confirm($order,$request->reason);
    }

    public function reject(Request $request)
    {
        $order = Orders::find($request->value);
        
        return order_reject($order,$request->reason);
    }
    public function order_details(String $id){

        $order = Orders::find($id);
        $this->authorize('view-any',Orders::class);


        if ($order) {
            return view('admin.orders.show',compact('order'));
        }   
        return redirect()->route('admin.orders.index');
    }
    public function complete_order_checkbox(Request $request){
        $msg = '';
        $error = false;
        foreach ($request->values as $id) {
            $order = Orders::find($id);
            $return = order_confirm($order,$request->reason);
            if (json_decode($return->content(),true)['msg'] == 'error') {
                $msg .= 'الطلب رقم ' . $order->id . ' - ' . json_decode($return->content(),true)['message'] . '<br>';
                $error = true;
            }else{
                $msg .= 'الطلب رقم ' . $order->id . ' - تم تأكيده <br>';
            }
        }
        if (!empty($msg) && $error) {
            $ret['msg'] = 'error';
    
            $ret['message'] = $msg;
        
            return response()->json($ret);
        }else{
            $ret['msg'] = 'success';
    
            $ret['message'] = 'تم تأكيد الطلبات';
        
            return response()->json($ret);
        }

    
           
    }
    public function reject_order_checkbox(Request $request){
        $msg = '';
        $error = false;
        foreach ($request->values as $id) {
            $order = Orders::find($id);
            $return = order_reject($order,$request->reason);
            if (json_decode($return->content(),true)['msg'] == 'error') {
                $msg .= 'الطلب رقم ' . $order->id . ' - ' . json_decode($return->content(),true)['message'] . '<br>';
                $error = true;
            }else{
                $msg .= 'الطلب رقم ' . $order->id . ' - تم رفضه <br>';
            }
        }
        if (!empty($msg) && $error) {
            $ret['msg'] = 'error';
    
            $ret['message'] = $msg;
        
            return response()->json($ret);
        }else{
            $ret['msg'] = 'success';
    
            $ret['message'] = 'تم رفض الطلبات';
        
            return response()->json($ret);
        }

    
           
    }
    public function orders_setting(Request $request){

        if ($request->order_refresh != 'on') {
            Settings::updateOrCreate(['key' => 'order_refresh'], ['value' => 'off']);
        }else{
            Settings::updateOrCreate(['key' => 'order_refresh'], ['value' => $request->order_refresh]);
        }
        Settings::updateOrCreate(['key' => 'order_refresh_every'], ['value' => $request->order_refresh_every]);

        return redirect()->back();
    }
    public function order_excel_export(Request $request){

        $orders = Orders::query();
        if ($request->hasAny(['search','datetime','status','user','product'])) {
            $value = $request->search;
            if (!empty($value)) {
                $orders->where(function($query) use ($value){
                    $query->where('id',$value)
                    ->orWhere('custom_field','LIKE',"%{$value}%")
                    ->orWhere('api_orderid',$value)
                    ->orWhereHas('product', function ($query) use ($value) {
                        $query->where('name', 'LIKE', "%{$value}%");
                    })->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', "%{$value}%");
                    });
                });
                
                
            }
            $fil_status = $request->status;
            if (!empty($fil_status)) {
                $orders->whereIn('status',$fil_status);
            }
            $fil_user = $request->user;
            if (!empty($fil_user)) {
                $orders->where('user_id',$fil_user);
            }
            
            $fil_product = $request->product;
            if (!empty($fil_product)) {
                $orders->where('product_id',$fil_product);
            }
            $fil_date = $request->datetime;
            if (!empty($fil_date)) {
                if(strpos($fil_date, ' to ') !== false) {
                    $strArray = explode(' to ',$fil_date);
                    $from = $strArray[0];
                    $to = $strArray[1];
                  } else {
                    $from = $fil_date;
                    $to = $fil_date;
                  }
                

                $orders->whereBetween('created_at', [$from, $to]);
            }
            
        }
        $orders = $orders->latest()->get();
        
     
        
        $path = public_path('users_statement/order.xlsx');
        if (File::exists($path)) {
            File::delete($path);  
        }
       return Excel::store(new OrdersExport($orders), 'order.xlsx','public_statement');
 
        
    }

    public function orders_resend_to_api(Request $request)
    {
        $order = Orders::find($request->order);
        $product_id = $order->product_id;
        $product = Products::find($order->product_id);
        $quantity = $order->quantity;
       
        $provider_product_selected = ProductApi::where('product_id',$product_id)->where('provider_name',$request->provider_resend_api)->first();
        if (!$provider_product_selected) {
            $ret['msg'] = 'error';
    
            $ret['message'] = 'لم يتم إيجاد مزود الخدمة';
        
            return response()->json($ret);   
        }
        $response = ApiTrait::new_api_order($order,$product, $quantity, $provider_product_selected);

        if ($response) {
            
            $status = $response['api_order_status'] ?? 'pending'; 
            
            if ($status == 'reject') {
                order_reject($order);
            }elseif ($status == 'completed') {
                order_confirm($order);
            }

            $ret['msg'] = 'success';
    
            $ret['message'] = 'تم إرسال الطلب';
        
            return response()->json($ret);   
        }
        $ret['msg'] = 'error';
    
        $ret['message'] = 'حصل خطأ ما';
    
        return response()->json($ret);   

    }


}
