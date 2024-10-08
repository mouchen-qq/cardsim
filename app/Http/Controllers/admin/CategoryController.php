<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\TempImage;
use App\Models\Categories;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',Categories::class);
        $categories = Categories::orderBy('sortby')->get();
        return view('admin.categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create',Categories::class);
        Session::forget('filename');
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required'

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
            //check for delete temporary image
            $temporary = TempImage::where('image', $namefile)->first();
    
            if ($temporary) { //if exist

                $path = storage_path() . '/app/files/tmp/' . $temporary->image;
                
                if (File::exists($path)) {

                    Storage::disk('public_uploads')->put($temporary->image, File::get($path));
                    
                    File::delete($path);

                    $temporary->delete();
                    
                    //slug
                    $slug = !empty($request->slug) ? $request->slug : $request->name;
                    $newSlug = $this->create_slug($slug);

                    $category = Categories::create([
                        'name' => $request->name,
                        'slug' => $newSlug,
                        'image' => $namefile,
                    ]);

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
        $category = Categories::find($id);

        $this->authorize('update',$category);
        if ($category) {
            return view('admin.categories.edit',compact('category'));
        }
        return redirect()->route('admin.categories.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required'

        ]);
        if ($validator->fails()) {

            $msg = '';
 
            $msg = $validator->errors();

            $ret['msg'] = 'warning'; 

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $category = Categories::find($id);

            //$this->authorize('update',$category);


            $image = $category->image;
            $namefile = Session::get('filename');
            if ($namefile) {
                $image = $namefile;
                $temporary = TempImage::where('image', $namefile)->first();

                if ($temporary) { //if exist temp image in database

                    $path = storage_path() . '/app/files/tmp/' . $temporary->image;
                    $oldpath = public_path() . '/uploads/' . $category->image;
                    if (File::exists($path)) {
    
                        Storage::disk('public_uploads')->put($temporary->image, File::get($path));
                        
                        File::delete($path);
                        File::delete($oldpath);
    
                        $temporary->delete();
                        
                    }
                    Session::forget('filename');
                }
                
            }
             //slug
             $slug = !empty($request->slug) ? $request->slug : $request->name;
             if ($category->slug != $slug) {
                $slug =  $this->create_slug($slug);
             }
             $update = $category->update([
                 'name' => $request->name,
                 'slug' => $slug,
                 'image' => $image,
             ]);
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
        $category = Categories::find($id);
        
        $this->authorize('delete',$category);
        if ($category) {
            if ($category->image) {
                $path = 'assets/uploads/'.$category->image;
                if (File::exists($path)) {
                     File::delete($path);
                }
            }
            $category->delete();

            return redirect('/admin/categories')->with('success','تم حدف التصنيف');
        }
        return redirect()->route('admin.categories.index');
    }

    public function create_slug($slug)
    {
        
        $slug = Str::slug($slug);
        $checkSlug = Categories::where('slug',$slug)->get();

        if(count($checkSlug) > 0){
            return $slug."-".count($checkSlug);
        }

        return $slug;
    }
}
