<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\User;
use App\Models\Cities;
use App\xpcard\xpcard;
use App\Models\Levels;
use App\Models\Company;
use App\Models\Products;
use App\Models\UserPrices;
use App\Models\Smmproviders;
use App\Models\A2zproviders;
use App\Models\CustomApis;
use Illuminate\Http\Request;
use App\Helpers\AdminPanel;
use App\apis\smsnumbers\smsnumbers;
use App\Http\Controllers\Controller;
use App\apis\apiproviders\apiproviders;
use App\Models\ProductLevels;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
       
        $this->authorize('view-any',Products::class);

        $all = Products::all()->count();
        $active = Products::where('status','active')->count();
        $inactive = Products::where('status','inactive')->count();

        $products = Products::orderBy('sortby')->paginate();
        
        if(request()->ajax()) {
            $products = Products::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $products->where(function($query) use ($value){
                    $query->where('id',$value)
                    ->orWhere('name','LIKE',"%{$value}%")
                    ->orWhere('selected_api',$value)
                    ->orWhereHas('company', function ($query) use ($value) {
                        $query->where('name', 'LIKE', "%{$value}%");
                    });
                });
            }
            if ($request->status == 'active') {
                $products->where('status','inactive');
            }
            if ($request->visibility == 'active') {
                $products->where('visibility','inactive');
            }
            if ($request->outofstock == 'active') {
                $products->whereHas('company',function($query){
                    $query->where('type','cards');
                })->whereHas('productcards',function($query){
                    $query->where('status','new');
                }, '<', 5);
            }

            $perPage = $request->perPage ?? '15';
            $products = $products->orderBy('sortby')->paginate($perPage);

            if ($products->count() > 0) {
                $msg = AdminPanel::products_table($products);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }
       

        return view('admin.products.index',compact('products','all','active','inactive'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
      $this->authorize('create',Products::class);
      $cities = Cities::latest()->get();
      $levels = Levels::all();
        $users = User::all();
        $companies = Company::all();
         $smmproviders = Smmproviders::where('status','active')->latest()->get();
        $a2zproviders = A2zproviders::where('status','active')->latest()->get();
        $customApis = CustomApis::where('status','active')->latest()->get();
        return view('admin.products.create',compact('companies','users','smmproviders','cities','levels','a2zproviders','customApis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create',Products::class);

        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'company_id'=>'required',
            'cost_price'=>'required|numeric|min:0',
            'profit_rate' => 'nullable|numeric|min:0',
            'sale_price'=>'required|numeric|gt:0'
        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            
         
            $product = Products::create($request->all());
           
            if ($product) {
                if (!empty($request->custom_user)) {
                    $custom_users = $request->custom_user;
                    $custom_prices = $request->custom_price;
                    for($count = 0; $count<count($custom_users); $count++){
                        $custom_user = $custom_users[$count];
                        $custom_price = $custom_prices[$count];

                        if (!empty($custom_user) && !empty($custom_price)) {
                            UserPrices::create([
                                'user_id' => $custom_user,
                                'product_id' => $product->id,
                                'price' => $custom_price
                            ]);
                        }
                    }
                
                }

                $levels = $request->post('levels');
        
                if (!empty($levels)) {
                    foreach ($levels as $key => $level) {
                        if (!empty($level)) {
                            ProductLevels::create([
                                'product_id' => $product->id,
                                'level_id' => $key,
                                'level_price' => $level,
                            ]);
                        }
                        
                    }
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
        $product = Products::find($id);
        if ($product) {
            return response()->json(['msg' => 'success', 'data' => AdminPanel::product_row_details($product)]);
        }
        return response()->json(['msg' => 'warning', 'message' => 'Data Gagal']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        
        $product = Products::find($id);
        $this->authorize('update',$product);
        $cities = Cities::latest()->get();
        $levels = Levels::all();
        $users = User::all();
         $smmproviders = Smmproviders::where('status','active')->latest()->get();
        $a2zproviders = A2zproviders::where('status','active')->latest()->get();
        $customApis = CustomApis::where('status','active')->latest()->get();

        $companies = Company::all();
    
        if ($product) {
            $userprices = UserPrices::where('product_id',$product->id)->get();
            return view('admin.products.edit',compact('product','companies','users','userprices','smmproviders','cities','levels','a2zproviders','customApis'));
        }
        return redirect()->route('admin.products.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Products::find($id);
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'company_id'=>'required',
            'cost_price'=>'required|numeric|min:0',
            'profit_rate' => 'nullable|numeric|min:0',
            'sale_price'=>'required|numeric|gt:0'
        ]);
       
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            if ($request->status != 'active') {
                $request->merge(['status' => 'inactive']);
            }
            if ($request->visibility != 'active') {
                $request->merge(['visibility' => 'inactive']);
            }
            $product->update($request->all());
            if ($product) {
                UserPrices::where('product_id',$product->id)->delete();
                if (!empty($request->custom_user)) {
                    $custom_users = $request->custom_user;
                    $custom_prices = $request->custom_price;
                    for($count = 0; $count<count($custom_users); $count++){
                        $custom_user = $custom_users[$count];
                        $custom_price = $custom_prices[$count];

                        if (!empty($custom_user) && !empty($custom_price)) {
                            UserPrices::create([
                                'user_id' => $custom_user,
                                'product_id' => $product->id,
                                'price' => $custom_price
                            ]);
                        }
                    }
                   
                }
                ProductLevels::where('product_id',$product->id)->delete();
                $levels = $request->post('levels');
                if (!empty($levels)) {
                    foreach ($levels as $key => $level) {
                        if (!empty($level)) {
                            ProductLevels::create([
                                'product_id' => $product->id,
                                'level_id' => $key,
                                'level_price' => $level,
                            ]);
                        }
                        
                    }
                }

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
        $Product = Products::find($id);
        $this->authorize('delete',$Product);
        if ($Product) {
           
            $Product->delete();

            return redirect('/admin/products')->with('success','تم حدف المنتج');
        }
        return redirect()->route('admin.products.index');
    }
    
    public function GetApiProducts(Request $request)
    {
        $product = (object)[
            'api_productid' => null,
            'api_number_service' => null,
            'api_number_country' => null,
        ];
        if (!empty($request->product) && is_numeric($request->product)) {
            $product = Products::find($request->product);
        }
        
        $data = '';
        $smmproviders = Smmproviders::select('name')->pluck('name')->toArray();
        $a2zproviders = A2zproviders::select('name')->pluck('name')->toArray();
        
        if ($request->value == 'xpcard') {
            $data = '<label class="ti-form-label mb-0 ">منتجات : <b>XP Card</b></label>
            <select name="api_productid" class="ti-form-select choices-apis" data-trigger id="choices-apis">
              <option value="">إختر المنتج ...</option>';
            $data .= xpcard_products($product->api_productid);
            $data .= '</select>';
       
        }elseif ($request->value == 'roodcard') {
            $data = '<label class="ti-form-label mb-0 ">منتجات : <b>RoodCard</b></label>
            <select name="api_productid" class="ti-form-select choices-apis" data-trigger id="choices-apis">
              <option value="">إختر المنتج ...</option>';
            $data .= roodcard_products($product->api_productid);
            $data .= '</select>';
        }elseif ($request->value == 'foxegame') {
            $data = '<label class="ti-form-label mb-0 ">منتجات : <b>Fox E Game</b></label>
            <select name="api_productid" class="ti-form-select choices-apis" data-trigger id="choices-apis">
              <option value="">إختر المنتج ...</option>';
            $data .= foxegame_products($product->api_productid);
            $data .= '</select>';
        }elseif ($request->value == 'mzg') {
            $data = '<label class="ti-form-label mb-0 ">منتجات : <b>mzg</b></label>
            <select name="api_productid" class="ti-form-select choices-apis" data-trigger id="choices-apis">
              <option value="">إختر المنتج ...</option>';
            $data .= mzg_products($product->api_productid);
            $data .= '</select>';
        }elseif ($request->value == 'smsactivate') {
            $data ='<div class="col-span-2 grid md:grid-cols-2 gap-4">';
                $data .= '<div class="space-y-2 mb-5 api_productsid oduration-300 ">';
                    $data .= '<label class="ti-form-label mb-0">إختر الحدمة  </label>';
                    $data .= '<select name="api_number_service" class="ti-form-select choices-apis" data-trigger >';
                    $data .= '<option value="">إختر الحدمة ...</option>';
                    $data .= smsnumber_services($product->api_number_service);
                    $data .= '</select>';
                $data .= '</div>';
                $data .= '<div class="space-y-2 mb-5 api_productsid duration-300 load_api_data">';
                    $data .= '<label class="ti-form-label mb-0">إختر الدولة </label>';
                    $data .= '<select name="api_number_country" class="ti-form-select choices-apis1" data-trigger >';
                        $data .= '<option value="">إختر الدولة ...</option>';
                        $data .= smsnumber_country(get_custom_api_data('smsactivate')->url,get_custom_api_data('smsactivate')->token,$product->api_number_country);
                    $data .= '</select>';
                $data .= '</div>'; 
            $data .='</div>';
        }elseif ($request->value == 'smshub') {
            $data ='<div class="col-span-2 grid md:grid-cols-2 gap-4">';
                $data .= '<div class="space-y-2 mb-5 api_productsid oduration-300 ">';
                    $data .= '<label class="ti-form-label mb-0">إختر الحدمة  </label>';
                    $data .= '<select name="api_number_service" class="ti-form-select choices-apis" data-trigger >';
                    $data .= '<option value="">إختر الحدمة ...</option>';
                    $data .= smsnumber_services($product->api_number_service);
                    $data .= '</select>';
                $data .= '</div>';
                $data .= '<div class="space-y-2 mb-5 api_productsid duration-300 load_api_data">';
                    $data .= '<label class="ti-form-label mb-0">إختر الدولة </label>';
                    $data .= '<select name="api_number_country" class="ti-form-select choices-apis1" data-trigger >';
                        $data .= '<option value="">إختر الدولة ...</option>';
                        $data .= smsnumber_country(get_custom_api_data('smshub')->url,get_custom_api_data('smshub')->token,$product->api_number_country);
                    $data .= '</select>';
                $data .= '</div>';
            $data .='</div>';
        }elseif (!empty($request->value) && in_array($request->value,$smmproviders)) {
            $smmproviders = Smmproviders::where('name',$request->value)->first();
            $data = '<label class="ti-form-label mb-0 ">منتجات : <b>'. $smmproviders->name .'</b></label>
            <select name="api_productid" class="ti-form-select choices-apis" data-trigger id="choices-apis">
              <option value="">إختر المنتج ...</option>';
            $data .= smmapi_products($smmproviders->url,$smmproviders->token,$product->api_productid);
            $data .= '</select>';
        }elseif (!empty($request->value) && in_array($request->value,$a2zproviders)) {
            $a2zproviders = A2zproviders::where('name',$request->value)->first();
            $data = '<label class="ti-form-label mb-0 ">منتجات : <b>'. $a2zproviders->name .'</b></label>
            <select name="api_productid" class="ti-form-select choices-apis" data-trigger id="choices-apis">
              <option value="">إختر المنتج ...</option>';
            $data .= a2zapi_products($a2zproviders->url,$a2zproviders->token,$product->api_productid);
            $data .= '</select>';
        }
        return $data;
    }
    public function change_data_visibility(Request $request)
    {
        Products::where('id',$request->id)->update([
            'visibility' => $request->type
        ]);
    }
    public function product_edit_custom_price(Request $request)
    {

        $product = Products::find($request->id);

        if ($product) {
            $product->update([
                'cost_price' => $request->value
            ]);
            return response()->json(['msg' => 'success', 'message' => 'good']);
        }
        return response()->json(['msg' => 'error', 'message' => 'error']);
     
    }
     public function custom_prices(Request $request){
        $usersprices = UserPrices::query();
        $products = Products::latest()->get();
        $users = UserPrices::orderBy('user_id')->get();

        if (!empty($request->user_filter)) {
            $usersprices->where('user_id',$request->user_filter);
        }
        if (!empty($request->product_filter)) {
            $usersprices->where('product_id',$request->product_filter);
        }
        $usersprices = $usersprices->latest()->paginate(20);
        return view('admin.products.customprices',compact('usersprices','products','users'));
    }

}
