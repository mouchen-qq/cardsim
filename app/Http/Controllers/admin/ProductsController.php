<?php

namespace App\Http\Controllers\admin;

use App\Apis\Helper\ApiConfig;
use App\Apis\SmsProviders;
use Validator;
use App\Models\User;
use App\Models\Cities;
use App\Models\Levels;
use App\Models\Company;
use App\Models\Products;
use App\Models\UserPrices;
use App\Models\Smmproviders;
use App\Models\A2zproviders;
use App\Models\CustomApis;
use Illuminate\Http\Request;
use App\Helpers\AdminPanel;
use App\Http\Controllers\Controller;
use App\Models\ApiProvider;
use App\Models\ApiSyncLogs;
use App\Models\ProductApi;
use App\Models\ProductLevels;
use Closure;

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
        $apiProviders = ApiProvider::where('status','active')->where('type','!=','SmsProviders')->latest()->get();
        
        return view('admin.products.create',compact('companies','users','apiProviders','cities','levels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create',Products::class);

        $this->authorize('create',Products::class);
  
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'company_id'=>'required',
            'type'=>'required',
            'cost_price'=>'required|numeric|min:0',
            'profit_rate' => 'nullable|numeric|min:0',
            'sale_price'=>'required|numeric|gt:0',
            'for_quantity'=>'required|numeric|gt:0',
            'minimum' => [
                function (string $attribute, mixed $value, Closure $fail) use($request) {
                    if ($request->enable_qty == 'on' && $value < 1) {
                        $fail('وجب إدخال قيمة اكبر من 0');
                    }
                },
            ],
            'maximum' => [
                function (string $attribute, mixed $value, Closure $fail) use($request) {
                    if ($request->enable_qty == 'on' && $value < 1) {
                        $fail('وجب إدخال قيمة اكبر من 0');
                    }
                },
            ]
        ]);

        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
             
            return response()->json($ret);

        }else{
            
         
            $product = Products::create($request->all());
           
            if ($product) { // i need make it single function to avoid duplicate

               //USERS CUSTOM PRICES --------------------------------------------------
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

                //PRODUCT LEVELS --------------------------------------------------
                if (!empty($request->level_value)) {
                    $level_ids = $request->level_id;
                    $level_types = $request->level_type;
                    $level_values = $request->level_value;
                    for($count = 0; $count<count($level_values); $count++){
                        $custom_id = $level_ids[$count];
                        $custom_type = $level_types[$count];
                        $custom_value = $level_values[$count];

                        if (!empty($custom_value) && !empty($custom_type)) {
                            ProductLevels::create([
                                'product_id' => $product->id,
                                'level_id' => $custom_id,
                                'level_type' => $custom_type,
                                'level_price' => $custom_value,
                            ]);
                        }
                    }
                }

                if (($product->type == 'apis')) {
                    if (!empty($request->panel_api_product_id)) {
                        for($count = 0; $count<count($request->panel_api_product_id); $count++){
                            ProductApi::create([
                                'product_id' => $product->id,
                                'provider_name' => $request->panel_api_provider[$count],
                                'provider_product_id' => $request->panel_api_product_id[$count],
                                'provider_product_name' => $request->panel_api_product_name[$count],
                                'panel_api_for_quantity' => $request->panel_api_for_quantity[$count] > 0 ? $request->panel_api_for_quantity[$count] : 1,
                                'price' => $request->panel_api_price[$count],
                                'available' => $request->panel_api_available[$count],
                                'default' => $request->panel_api_default[$count],
                                'status' => $request->panel_api_status[$count],
                                'reponde' => $request->panel_api_reponde[$count],
                                'reject' => $request->panel_api_reject[$count],
                            ]);
                        }
                    }

                }
                
               
                
                return response()->json(['msg' => 'success', 'message' => 'good', 'id' => $product->id]);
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
        $apiProviders = ApiProvider::where('status','active')->where('type','!=','SmsProviders')->latest()->get();

        $companies = Company::all();
    
        if ($product) {
            $userprices = UserPrices::where('product_id',$product->id)->get();
            return view('admin.products.edit',compact('product','companies','users','userprices','apiProviders','cities','levels'));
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
            'type'=>'required',
            'cost_price'=>'required|numeric|min:0',
            'profit_rate' => 'nullable|numeric|min:0',
            'sale_price'=>'required|numeric|gt:0',
            'for_quantity'=>'required|numeric|gt:0',
            'minimum' => [
                function (string $attribute, mixed $value, Closure $fail) use($request) {
                    if ($request->enable_qty == 'on' && $value < 1) {
                        $fail('وجب إدخال قيمة اكبر من 0');
                    }
                },
            ],
            'maximum' => [
                function (string $attribute, mixed $value, Closure $fail) use($request) {
                    if ($request->enable_qty == 'on' && $value < 1) {
                        $fail('وجب إدخال قيمة اكبر من 0');
                    }
                },
            ]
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
                //USERS CUSTOM PRICES --------------------------------------------------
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
 
                 //PRODUCT LEVELS --------------------------------------------------
               
                ProductLevels::where('product_id',$product->id)->delete();
                if (!empty($request->level_value)) {
                    $level_ids = $request->level_id;
                    $level_types = $request->level_type;
                    $level_values = $request->level_value;
                    for($count = 0; $count<count($level_values); $count++){
                        $custom_id = $level_ids[$count];
                        $custom_type = $level_types[$count];
                        $custom_value = $level_values[$count];

                        if (!empty($custom_value) && !empty($custom_type)) {
                            ProductLevels::create([
                                'product_id' => $product->id,
                                'level_id' => $custom_id,
                                'level_type' => $custom_type,
                                'level_price' => $custom_value,
                            ]);
                        }
                    }
                }
                
                //PRODUCT API PANEL -------------------------------------------------
                
                if (($product->type == 'apis')) {

                    ProductApi::where('product_id',$product->id)->delete();
                    if (!empty($request->panel_api_product_id)) {
                        for($count = 0; $count<count($request->panel_api_product_id); $count++){
                            ProductApi::create([
                                'product_id' => $product->id,
                                'provider_name' => $request->panel_api_provider[$count],
                                'provider_product_id' => $request->panel_api_product_id[$count],
                                'provider_product_name' => $request->panel_api_product_name[$count],
                                'panel_api_for_quantity' => $request->panel_api_for_quantity[$count] > 0 ? $request->panel_api_for_quantity[$count] : 1,
                                'price' => $request->panel_api_price[$count],
                                'available' => $request->panel_api_available[$count],
                                'default' => $request->panel_api_default[$count],
                                'status' => $request->panel_api_status[$count],
                                'reponde' => $request->panel_api_reponde[$count],
                                'reject' => $request->panel_api_reject[$count],
                            ]);
                        }
                    }

                }

                return response()->json(['msg' => 'success', 'message' => 'good', 'id' => $product->id]);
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
    public function GetNumberProducts(Request $request)
    {
        $apiProvider = ApiProvider::where('name',$request->provider)->first();
        if ($apiProvider) {
            $api = new SmsProviders($apiProvider);
            $products_json = $api->getProducts();
            if (!empty($products_json)) {
                $data = '<label class="ti-form-label mb-0">إختر الدولة </label>';
                $data .= '<select name="api_number_country" class="ti-form-select select2 api_number_country">';
                $data .= '<option value="">إختر ...</option>';
                foreach ($products_json as $product){
                    $data .= '<option title="Price: '. $product['price'] .' - Status: '. ($product['available'] ? 'available' : 'not available') .'" data-name="'. $product['name'] .'" data-available="'. $product['available'] .'" data-price="'. $product['price'] .'" value="'.$product['id'].'">'.$product['name'].'</option>';
                }
                $data .= '</select>';
                
                                
                                  
                                  
                                
                return response()->json(['msg' => 'success', 'message' => $data]);
            }else{
                return response()->json(['msg' => 'warning', 'message' => 'خطأ فالإتصال']);
            }
            
        }
        return response()->json(['msg' => 'warning', 'message' => 'حصل خطأ ما']);

    }
    public function GetApiProducts(Request $request)
    {
        $apiProvider = ApiProvider::find($request->provider);
        if ($apiProvider) {
            
            $api = ApiConfig::initializeApi($apiProvider);

            if ($api) {
                $products_json = $api->getProducts(); 
                if (!empty($products_json)) {
                    $data = '<div class="space-y-2"><label class="ti-form-label mb-0 ">منتجات : <b>'. $apiProvider->name .'</b></label>
                    <select name="" class="ti-form-select choices-apis" data-trigger id="choices-apis">
                    <option value="">إختر المنتج ...</option>';
                    foreach ($products_json as $product){
                        $data .= '<option title="Price: '. $product['price'] .' - Status: '. ($product['available'] ? 'available' : 'not available') .'" data-name="'. $product['name'] .'" data-available="'. $product['available'] .'" data-price="'. $product['price'] .'" value="'.$product['id'].'">'.$product['name'].'</option>';
                    }
                    $data .= '</select></div>';

                    return response()->json(['msg' => 'success', 'message' => $data]);
                }else{
                    return response()->json(['msg' => 'warning', 'message' => 'خطأ فالإتصال']);
                }
            }else{
                return response()->json(['msg' => 'warning', 'message' => 'يرجى التحقق من ملفات API']);
            }
            
            
        }
        return response()->json(['msg' => 'warning', 'message' => 'حصل خطأ ما']);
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
    public function product_sync_api(Request $request)
    {

        $apiProvider = ApiProvider::where('name',$request->provider_name)->first();
        if (!$apiProvider) {
            return response()->json(['msg' => 'danger', 'message' => ' لم يتم ايجاد المزود ' . $request->provider_name]);
        }
        
        $api = ApiConfig::initializeApi($apiProvider);
        if (!$api) {
            return response()->json(['msg' => 'danger', 'message' => 'حصل خطأ فالإتصال بالمزود']);
        }
        $provider_id = $request->provider_product_id;
        if ($apiProvider->type == "A2zProviders") {
            $product_json = $api->getProduct($provider_id);

            $filteredArray = array_shift($product_json) ?? '';
        }else{
            $products_json = $api->getProducts();


            $filteredArray = array_filter($products_json, function($product) use ($provider_id) {
                return $product['id'] == $provider_id;
            });
            $filteredArray = array_shift($filteredArray) ?? '';
        }

        if (!empty($filteredArray)) {
            return response()->json(['msg' => 'success', 'message' => 'تم تحديت البيانات', 'data' => $filteredArray]);
        }
        return response()->json(['msg' => 'danger', 'message' => 'لم يتم إيجاد المنتج']);
    }

    public function product_synclogs(Request $request) {
        $apisynclogs = ApiSyncLogs::query();

        $empty_filter =false;

        $apisynclogs = $apisynclogs->latest()->paginate(20);
        return view('admin.products.synclog',compact('apisynclogs'));
    }

}
