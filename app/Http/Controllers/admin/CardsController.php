<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\Products;
use App\Models\ProductCards;
use Illuminate\Http\Request;
use App\Helpers\AdminPanel;
use App\Imports\ProductdataImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;

class CardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
       
        $this->authorize('productdata',Products::class);
        $pins = ProductCards::orderBy('id', 'DESC')->paginate();
        
        if(request()->ajax()){
            $pins = ProductCards::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $pins->where(function($query) use ($value){
                    $query->where('code', 'LIKE', '%'.$value. '%')
                    ->orWhere('created_at',$value)
                    ->orWhereHas('user', function ($query) use ($value) {
                        $query->where('name', 'LIKE', '%'.$value. '%');
                    });
                });
            }
          
            $pins = $pins->orderBy('id', 'DESC')->paginate();
            if ($pins->count() > 0) {
                $msg = AdminPanel::productData_table($pins);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }
        
        return view('admin.productsdata.index',compact('pins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //return view('admin.productsdata.create');
    }
    public function upload(string $id)
    {
        $product = Products::find($id);
        if ($product) {
            return view('admin.productsdata.create',compact('product'));
        }
        return redirect()->back();

    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'productdata'=>'required',
        ]);
        $error = '';
        $alldata = explode("\n", $request->productdata);

        foreach ($alldata as $data) {
            $data = str_replace("\r", '', $data);
            $checkifhassame = ProductCards::where('code',$data)->where('product_id',$request->product_id)->first();
            if ($checkifhassame) {
                $error .= $data . PHP_EOL;
            }else{
                ProductCards::create([
                    'product_id' => $request->product_id,
                    'code' => $data,
                    'status' => 'new'
                ]);
            }
        }
        if (!empty($error)) {
            return redirect()->route('admin.productsdata_upload',$request->product_id)
        ->with('error',trim($error));
        }
        return redirect()->route('admin.productsdata_upload',$request->product_id)
        ->with('success','تم رفع البيانات بنجاح');
        
    }
    public function excel_upload(Request $request)
    {
       $request->validate([
            'excel_upload'=>'required|mimes:xlsx, xls'
        ]);

    if (empty($request->file('excel_upload'))) {
        
         return back()->with('excel_error','there s no excel file');
    }
     else{
        
        //$upload = Excel::import(new ProductdataImport($request->product_id), request()->file('excel_upload'));
        $excc = request()->file('excel_upload');
        $import =  new ProductdataImport($request->product_id);
        $import->import($excc);
        //dd($import->show_erros());
        if($import->show_erros()){
            return back()->with(['excel_errors' => $import->show_erros()]);
        }
    }
    return redirect()->route('admin.productsdata_upload',$request->product_id)
        ->with('success','تم رفع البيانات بنجاح');
    }
    /**
     * Display the specified resource.
     */
    public function show(Request $request , string $id)
    {
        $product = Products::find($id);
    
     
        if ($product) {
            $pins = ProductCards::query()->where('product_id',$id);
            $empty_filter =false;
            if ($request->has('filer_search')) {
                $value = $request->filer_search;
                if (!empty($value)) {
                    $pins->where(function($query) use ($value){
                        $query->where('code',$value)
                        ->orWhere('created_at',$value)
                        ->orWhereHas('user', function ($query) use ($value) {
                            $query->where('name', 'LIKE', '%'.$value. '%');
                        });
                    });
                }
                
                
            }
            $pins = $pins->orderBy('id', 'DESC')->latest()->paginate(20);
            
            $notused = ProductCards::where('product_id',$id)->where('status','new')->count();
            $used = ProductCards::where('product_id',$id)->where('status','used')->count();
            
            
            return view('admin.productsdata.show',compact('pins','product','notused','used'));
        }
        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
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
        $ProductCards = ProductCards::find($id);
    
        if ($ProductCards) {
            $product_id = $ProductCards->product_id;
            $ProductCards->delete();

            return redirect(route('admin.productsdata.show',$product_id))->with('success','تم حدف العنصر بنجاح');
        }
        return redirect()->route('admin.companies.index');
    }
}
