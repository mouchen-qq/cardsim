<?php

namespace App\Http\Controllers\Admin;

use Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blackuser;

class BlackuserController extends Controller
{ 
      /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blackuser = Blackuser::latest()->get();
        return view('admin.blackuser.index',compact('blackuser'));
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

            'user_id'=>'required'

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
         
            $notes = Blackuser::create($request->all());
            if ($notes) {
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
        $note = Blackuser::findOrFail($id);

        //$this->authorize('update',$note);

        if ($note) {
            return view('admin.black-user.edit',compact('note'));
        }
        return redirect()->route('admin.black-user.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $note = Blackuser::find($id);
        //$this->authorize('update',$note);
        $validator = Validator::make($request->all(), [

            'user_id'=>'required'

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
         
            $notes = $note->update($request->all());
            if ($notes) {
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
        $notes = Blackuser::find($id);
      //  $this->authorize('delete',$notes);
        if ($notes) {
          
            $notes->delete();

            return redirect('/admin/black-user')->with('success','تم حدف ايدي اللاعب');
        }
        return redirect()->route('admin.black-user.index');
    }

    
}  
