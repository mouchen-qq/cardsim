<?php

namespace App\Http\Controllers\admin;


use Closure;
use Validator;
use App\Models\Cities;
use App\Models\Company; 
use App\Models\TempImage;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;
use App\Rules\CompaniesRules;
use App\Http\Controllers\Controller;
use App\Models\Categories;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource. 
     */
      public function index(Request $request)
    {
        $this->authorize('view-any',Company::class);

        $all = Company::all()->count();
        $active = Company::where('status','active')->count();
        $inactive = Company::where('status','inactive')->count();
        $companies = Company::orderBy('sortby')->paginate();

        if(request()->ajax()){
            $companies = Company::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $companies->where(function($query) use ($value){
                    $query->where('id',$value)
                    ->orWhere('name','LIKE',"%{$value}%");
                });
            }
            $perPage = $request->perPage ?? '15';
            $companies = $companies->orderBy('sortby')->paginate($perPage);

            
            if ($companies->count() > 0) {
                $msg = AdminPanel::companies_table($companies);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }

        return view('admin.company.index',compact('companies','all','active','inactive'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create',Company::class);
        
        $cities = Cities::latest()->get();
        $categories = Categories::where('status','active')->latest()->get();

        Session::forget('filename');
        return view('admin.company.create',compact('cities','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create',Company::class);
        
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'type'=>'required',
            'category_id'=>'required',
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
            ], 
            'custom_field' => [
                function (string $attribute, mixed $value, Closure $fail) use($request) {
                    if ($request->enable_field == 'on' && empty($value) ) {
                        $fail('يرجى إدخال اسم الحقل');
                    }
                },
            ],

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

                    Storage::disk('public_uploads')->put($temporary->image, File::get($path));
                    
                    File::delete($path);

                    $temporary->delete();
                    
                    $company = Company::create($request->all());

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
        $company = Company::find($id);
        $categories = Categories::where('status','active')->latest()->get();
        $this->authorize('update',$company);
        $cities = Cities::latest()->get();
        if ($company) {
            return view('admin.company.edit',compact('company','cities','categories'));
        }
        return redirect()->route('admin.companies.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'type'=>'required',
            'category_id'=>'required',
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
            ], 
            'custom_field' => [
                function (string $attribute, mixed $value, Closure $fail) use($request) {
                    if ($request->enable_field == 'on' && empty($value) ) {
                        $fail('يرجى إدخال اسم الحقل');
                    }
                },
            ],

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $company = Company::find($id);

            $this->authorize('update',$company);

            //get image from session 
            //update image input
            if ($request->enable_qty != 'on') {
                $request->merge(['enable_qty' => null]);
            }
            if ($request->enable_field != 'on') {
                $request->merge(['enable_field' => null]);
            }
            if ($request->check_player_enable != 'on') {
                $request->merge(['check_player_enable' => null]);
            }
            if (empty($request->visibility)) {
                $request->merge(['visibility' => []]);
            }
            //check if isset uploaded image
            $request->merge(['image' => $company->image]);
            $namefile = Session::get('filename');
            if ($namefile) {
                $request->merge(['image' => $namefile]);
                $temporary = TempImage::where('image', $namefile)->first();

                if ($temporary) { //if exist temp image in database

                    $path = storage_path() . '/app/files/tmp/' . $temporary->image;
                    $oldpath = public_path() . '/uploads/' . $company->image;
                    if (File::exists($path)) {
    
                        Storage::disk('public_uploads')->put($temporary->image, File::get($path));
                        
                        File::delete($path);
                        File::delete($oldpath);
    
                        $temporary->delete();
                        
                    }
                    Session::forget('filename');
                }
                
            }
            $update = $company->update($request->all());
            if ($update) {
                return response()->json(['msg' => 'success', 'message' => 'good']);
            }
            
            return response()->json(['msg' => 'warning', 'message' => 'Data Gagal']);
        }
    }

    /**company
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        

        $company = Company::find($id);
        $this->authorize('delete',$company);

        if ($company) {
            if ($company->image) {
                $path = 'assets/uploads/'.$company->image;
                if (File::exists($path)) {
                     File::delete($path);
                }
            }
            $company->delete();

            return redirect('/admin/companies')->with('success','تم حدف الشركة');
        }
        return redirect()->route('admin.companies.index');
    }
}
