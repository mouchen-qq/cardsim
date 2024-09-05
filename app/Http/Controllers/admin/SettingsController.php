<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public $setting;

    public function __construct()
    {
        $this->setting = new Settings();

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',Settings::class);

        $company = Company::orderBy('sortby')->get();
        $settings = $this->setting;
        return view('admin.setting.index',compact('settings','company'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('update',$this->setting);
    
        if (empty($request->logo)) {
            $path = 'assets/images/'.$this->setting->value("logo");
            if (File::exists($path)) {
                File::delete($path);
            }
            Settings::updateOrCreate(['key' => 'logo'], ['value' => '']);
        }
        if (empty($request->darklogo)) {
            $path = 'assets/images/'.$this->setting->value("darklogo");
            if (File::exists($path)) {
                File::delete($path);
            }
            Settings::updateOrCreate(['key' => 'darklogo'], ['value' => '']);
        }
        if (empty($request->favicon)) {
            $path = 'assets/images/'.$this->setting->value("favicon");
            if (File::exists($path)) {
                File::delete($path);
            }
            Settings::updateOrCreate(['key' => 'favicon'], ['value' => '']);
        }
        if ($request->enable_sign_in != 'active') {
            $request->merge(['enable_sign_in' => 'inactive']);
        }
        if ($request->enable_google_sign_in != 'active') {
            $request->merge(['enable_google_sign_in' => 'inactive']);
        }
        $settings = $request->except('logo','darklogo','favicon');
        foreach ($settings as $key => $value) {
            Settings::updateOrCreate(['key' => $key], ['value' => (isset($value)) ? $value : '']);
            
        }

        return back()->with('success','تم رفع البيانات بنجاح');

    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function uploadlogo(Request $request)
    {
      
        $logo = $request->file('logo');
        $darklogo = $request->file('darklogo');
        $favicon = $request->file('favicon');

        if (!empty($logo)) {
            $filename = hexdec(uniqid()) . '.' . $logo->extension();
            $logo->move('assets/images/', $filename);  
            Settings::updateOrCreate(['key' => 'logo'], ['value' => $filename]);
        }
        if (!empty($darklogo)) {
            $filename = hexdec(uniqid()) . '.' . $darklogo->extension();
            $darklogo->move('assets/images/', $filename);  
            Settings::updateOrCreate(['key' => 'darklogo'], ['value' => $filename]);
        }
        if (!empty($favicon)) {
            $filename = hexdec(uniqid()) . '.' . $favicon->extension();
            $favicon->move('assets/images/', $filename);  
            Settings::updateOrCreate(['key' => 'favicon'], ['value' => $filename]);
        }

        return $filename;
    }
    public function destroylogo(Request $request ,string $id)
    {
       $fileId = request()->getContent(); 
       $logo = Settings::where('value',$fileId)->first();
       
        if ($logo) {
            $path = 'assets/images/'.$logo->value;
            if (File::exists($path)) {
                File::delete($path);
            }
            $logo->delete();
        }
    }

    public function settings_sortby(Request $request)
    {
       
        if (!empty($request->value)) {
            foreach ($request->value as $key => $value) {
                Company::where('id',$value)->update([
                    'sortby' => $key
                ]);
            }
        }
    }
    public function admin_info(Request $request){

        $user = Auth::user();

        if ($request->email_auth != 'on') {
            $request->merge(['email_auth' => 0]); 
        }
        if ($request->googlefactor != '1') {
            $request->merge(['googlefactor' => 0]); 
        }
        $update = $user->update($request->except('password'));
        if($request->password != null){
            $user->update([
                'password'=>Hash::make($request->password),                
            ]); 
        }
        if ($update) {
            return redirect()->back()->with('success','تم تحديت البيانات');
        }
    }
    public function verify_google_two(Request $request){
        $google2fa = app('pragmarx.google2fa');
        $user = Auth::user();
        $request->validate([
            'google2fa_secret' => 'required|string',
            'insert_code' => 'required|string',
        ]);

        // Verify the 2FA code
        $valid = $google2fa->verifyKey($request->google2fa_secret, $request->insert_code);
        if ($valid) {
            $user->update([
                'googlefactor' => '1',
                'google2fa_secret' => $request->google2fa_secret,
            ]);
            $request->session()->put('2fa_authenticated', true);    
            return response()->json(['message' => 'success']);
        } else {
            return response()->json(['message' => 'يرجى إدخال رمز صحيح']);
        }
  }



}
