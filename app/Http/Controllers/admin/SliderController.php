<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\Slider;
use App\Models\TextSlider;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',Slider::class);
        $sliders = Slider::orderBy('orderby')->get();
        $textslider = TextSlider::orderBy('orderby')->get();
        return view('admin.sliders.index',compact('sliders','textslider'));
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
 
                     Storage::disk('public_uploads')->put($temporary->image, File::get($path));
                     
                     File::delete($path);
 
                     $temporary->delete();
                     
                     $slider = Slider::create($request->all());
 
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
        $slider = Slider::find($id);
        if ($slider) {
           
            $slider->delete();

            return redirect('/admin/sliders')->with('success','تم حدف السلايدر');
        }
        return redirect()->route('admin.products.index');
    }
    public function textslider_destroy(string $id)
    {
    
        $slider = TextSlider::find($id);
        if ($slider) {
           
            $slider->delete();

            return redirect('/admin/sliders')->with('success','تم حدف السلايدر');
        }
        return redirect()->route('admin.products.index');
    }
    public function text_sliders_store(Request $request)
    {
       
        $validator = Validator::make($request->all(), [

            'content'=>'required',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
         
            $slider = TextSlider::create($request->all());
                     
            if ($slider) { //if exist
                return response()->json(['msg' => 'success', 'message' => 'good']);
            }
            return response()->json(['msg' => 'warning', 'message' => 'Data Gagal']);
        }
    }
    public function slider_sortby(Request $request)
    {
       
        if (!empty($request->value)) {
            foreach ($request->value as $key => $value) {
                Slider::where('id',$value)->update([
                    'orderby' => $key
                ]);
            }
        }
    }
    public function textsliders_sortby(Request $request)
    {
       
        if (!empty($request->value)) {
            foreach ($request->value as $key => $value) {
                TextSlider::where('id',$value)->update([
                    'orderby' => $key
                ]);
            }
        }
    }
}
