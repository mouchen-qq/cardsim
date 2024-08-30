<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Http\Controllers\Controller;
use App\Models\Pages;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',Pages::class);
        $pages = Pages::latest()->get();
        return view('admin.pages.index',compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create',Pages::class);
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'title'=>'required',
            'slug'=>'required|unique:pages,slug',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
        
            $page = Pages::create($request->all());
            if ($page) {
               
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        

        $page = Pages::find($id);
        $this->authorize('update',$page);
        
        if ($page) {
            return view('admin.pages.edit',compact('page'));
        }
        return redirect()->route('admin.pages.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $page = Pages::find($id);
        $this->authorize('update',$page);

        $validator = Validator::make($request->all(), [

            'title'=>'required',
            'slug'=>"required|unique:pages,slug,$page->id",

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
        
            $update = $page->update($request->all());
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
        $page = Pages::find($id);
        $this->authorize('delete',$page);
        if ($page) {
            $page->delete();

            return redirect('/admin/pages')->with('success','تم حدف الصفحة');
        }
        return redirect()->route('admin.pages.index');
    }
}
