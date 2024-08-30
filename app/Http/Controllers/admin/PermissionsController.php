<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Permissions;
use Illuminate\Http\Request;

use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isNull;

class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-Any', Permissions::class);

        $permissions = Permissions::latest()->get();
        return view('admin.permissions.index',compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Permissions::class);
        return view('admin.permissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
        ]);
        $permission = Permissions::create($request->all());
        if ($permission) {
            return redirect()->back()->with('success', "تم إضافة مجموعة جديدة");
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

        $perm = Permissions::find($id);
        $this->authorize('update', $perm);
        if ($perm) {
            return view('admin.permissions.edit',compact('perm'));
        }
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $perm = Permissions::find($id);
        $request->validate([
            'name'=>'required',
        ]);
   
      
        $permission = $perm->update([
            'name'=> $request->name,
            'access'=> $request->access == null ? [""] : $request->access,
        ]);
        if ($permission) {
            return redirect()->back()->with('success', "تم التعديل بنجاح");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $perm = Permissions::find($id);
        $this->authorize('delete',$perm);
        if ($perm) {
            $perm->delete(); 
        }
        return redirect()->route('admin.permissions.index')->with('success','تم حدف المجموعة بنجاح');
    }
}
