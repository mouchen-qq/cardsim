<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\Levels;
use App\Models\TempImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class LevelsController extends Controller
{
    /** 
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',Levels::class);
        $levels = Levels::latest()->get();
        return view('admin.levels.index',compact('levels'));
    } 

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $this->authorize('create',Levels::class);
        return view('admin.levels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required|unique:levels,name',
            'target'=>'required',
            'low_target'=>'required',
            'ratio'=>'required',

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
                    
                    $levels = Levels::create($request->all());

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
        $level = Levels::find($id);
        $this->authorize('update',$level);
        if ($level) {
            return view('admin.levels.edit',compact('level'));
        }
        return redirect()->route('admin.levels.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $levels = Levels::find($id);
        $validator = Validator::make($request->all(), [

            'name'=>"required|unique:levels,name,$levels->id",
            'target'=>'required',
            'low_target'=>'required',
            'ratio'=>'required',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
        
        


          
            //check if isset uploaded image
            $request->merge(['image' => $levels->image]);
            $namefile = Session::get('filename');
            if ($namefile) {
                $request->merge(['image' => $namefile]);
                $temporary = TempImage::where('image', $namefile)->first();

                if ($temporary) { //if exist temp image in database

                    $path = storage_path() . '/app/files/tmp/' . $temporary->image;
                    $oldpath = public_path() . '/uploads/' . $levels->image;
                    if (File::exists($path)) {
    
                        Storage::disk('public_uploads')->put($temporary->image, File::get($path));
                        
                        File::delete($path);
                        File::delete($oldpath);
    
                        $temporary->delete();
                        
                    }
                    Session::forget('filename');
                }
                
            }
            $update = $levels->update($request->all());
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
        $level = Levels::find($id);
        $this->authorize('delete',$level);
        if ($level) {
            $level->delete();

            return redirect('/admin/levels')->with('success','تم المستوى');
        }
        return redirect()->route('admin.levels.index');
    }
}
