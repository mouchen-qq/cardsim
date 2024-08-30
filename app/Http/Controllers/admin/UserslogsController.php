<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\UsersLogs;
use App\Helpers\AdminPanel;
use Illuminate\Http\Request;

class UserslogsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view-any',UsersLogs::class);
        $userlogs = UsersLogs::latest()->paginate();

        if(request()->ajax()){
            $userlogs = UsersLogs::query();
            if (!empty($request->search)) {
                $value = $request->search;
                $userlogs->where(function($query) use ($value){
                    $query->where('action_id',$value)
                            ->orWhereHas('user', function ($query) use ($value) {
                                $query->where('name', 'LIKE', '%'.$value. '%');
                            });
                });
            }
            $fil_status = $request->action;
            if (!empty($fil_status)) {
                $userlogs->where('action',$fil_status);
            }

            $fil_date = $request->datetime;
            if (!empty($fil_date)) {
                if(strpos($fil_date, ' to ') !== false) {
                    $strArray = explode(' to ',$fil_date);
                    $from = $strArray[0];
                    $to = $strArray[1];
                  } else {
                    $from = $fil_date;
                    $to = $fil_date;
                  }
                

                $userlogs->whereBetween('created_at', [$from, $to]);
            }
            $userlogs = $userlogs->latest()->paginate();
            if ($userlogs->count() > 0) {
                $msg = AdminPanel::userlogs_table($userlogs);
            
                $ret['msg'] = 'success';
    
                $ret['message'] = mb_convert_encoding($msg, 'UTF-8', 'UTF-8');
    
                return response()->json($ret);
            }
            $ret['msg'] = 'warning';
    
            $ret['message'] = 'error';
            
            return response()->json($ret);
        }

        return view('admin.userslogs.index',compact('userlogs'));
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
        //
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
        //
    }
}
