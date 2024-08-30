<?php

namespace App\Http\Controllers\admin;

use Validator;
use App\Models\Company;
use App\Models\CompanyNotes;
use Illuminate\Http\Request;
use App\Helpers\AdminPanel;
use App\Http\Controllers\Controller;

class NotesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view-any',CompanyNotes::class);
       $notes = CompanyNotes::latest()->paginate();
       $companies = Company::all();


       if(request()->ajax()){
        $notes = CompanyNotes::query();
        if (!empty($request->search)) {
            $value = $request->search;
            $notes->where(function($query) use ($value){
                $query->where('id',$value)
                ->orWhere('text','LIKE',"%{$value}%");
            });
        }
      
        $notes = $notes->latest()->paginate();
        if ($notes->count() > 0) {
            $msg = AdminPanel::companiesNotes_table($notes);
        
            $ret['msg'] = 'success';

            $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');

            return response()->json($ret);
        }
        $ret['msg'] = 'warning';

        $ret['message'] = 'error';
        
        return response()->json($ret);
    }
       return view('admin.notes.index',compact('notes','companies'));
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

        $this->authorize('create',CompanyNotes::class);

        $validator = Validator::make($request->all(), [

            'text'=>'required',
            'type'=>'required',
            'companies_id'=>'required'

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
         
            $notes = CompanyNotes::create($request->all());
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
        $note = CompanyNotes::findOrFail($id);

        $this->authorize('update',$note);

        $companies = Company::all();
        if ($note) {
            return view('admin.notes.edit',compact('note','companies'));
        }
        return redirect()->route('admin.notes.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $note = CompanyNotes::find($id);
        $this->authorize('update',$note);
        $validator = Validator::make($request->all(), [

            'text'=>'required',
            'type'=>'required',
            'companies_id'=>'required'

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
        $notes = CompanyNotes::find($id);
        $this->authorize('delete',$notes);
        if ($notes) {
          
            $notes->delete();

            return redirect('/admin/notes')->with('success','تم حدف الملاحظة');
        }
        return redirect()->route('admin.notes.index');
    }

    public function actions(Request $request)
    {
        $ids = $request->value;
        $action = $request->action;

        if ($action == 'delete') {

            $notes = CompanyNotes::whereIn('id', $ids)->delete();
            $msg = 'تم حدف الملاحظات';
        }elseif ($action == 'active') {

            $notes = CompanyNotes::whereIn('id', $ids)->update(['status' => 'active']);
            $msg = 'تم نفعيل الملاحظات';
        }elseif ($action == 'inactive') {

            $notes = CompanyNotes::whereIn('id', $ids)->update(['status' => 'inactive']);
            $msg = 'تم إخفاء الملاحظات';
        }
        if ($notes) {
            
            $ret['msg'] = 'success';
            $ret['message'] = $msg;
            return response()->json($ret);
            
        }
        $ret['msg'] = 'warning';
        $msg = 'حصل خطأ ما';
        return response()->json($ret);  
    }  
}  
