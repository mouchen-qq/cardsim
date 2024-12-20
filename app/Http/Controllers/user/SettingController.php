<?php

namespace App\Http\Controllers\user;

use Validator;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$orders = Orders::where('user_id',Auth::id())->latest()->get();
        return view('user.setting');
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

            'phone' => 'nullable',
        ]);
        if ($validator->errors()->has(['phone'])) {

            $msg = '';

            $msg = $validator->errors()->first();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
        
            $user = auth()->user()->update([
                'phone' => $request->phone,
                'email_auth' => $request->email_auth,
                'googlefactor' => $request->googlefactor,
                'enable_biometric' => $request->googlefactor == 0 ? 'off' : auth()->user()->enable_biometric
            ]);
            
            if ($user) {
                return response()->json(['msg' => 'success', 'message' => 'تم تحديت البيانات بنجاح']);
            }
            return response()->json(['msg' => 'warning', 'message' => 'خدت خطأ ما']);
            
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
        //
    }
    public function change_password(Request $request)
    {
    


        

        $validator = Validator::make($request->all(), [

            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);
        if ($validator->errors()->hasAny(['old_password', 'new_password'])) {

            $msg = '';

            $msg = $validator->errors()->first();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{

            if(!Hash::check($request->old_password, auth()->user()->password)){
                return response()->json(['msg' => 'warning', 'message' => 'كلمة السر القديمة غير صحيحة']);
            }
    
            $user = Auth::user();
            DB::table('sessions')->where('user_id',$user->id)->delete();
            $user = auth()->user()->update([
                'password' => Hash::make($request->new_password),    
                'remember_token' => null
            ]);
            
            if ($user) {
                return response()->json(['msg' => 'success', 'message' => 'تم تعديل كلمة السر بنجاح']);
            }
            return response()->json(['msg' => 'warning', 'message' => 'Data Gagal']);
            
        }  
    }
    public function profile_image(Request $request){
        $validator = Validator::make($request->all(), [

            'image'=> 'required|image|mimes:png,jpg,jpeg|max:1024',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            $user = Auth::user();
            //process upload from filepond
            $file = $request->file('image');
            $filename = hexdec(uniqid()) . '.' . $file->extension();
            Session::put('filename', $filename); //save session filename
            Storage::disk('public_profiles')->put($filename, file_get_contents($file));
    
            $user->update([
                'image' => $filename
            ]);
            
            return 'success';
        }
        
    }
    public function destroy_profile_image(Request $request){
        $user = Auth::user();
     
        $path = public_path() . '/profiles/' . $user->image;

     
        if (File::exists($path)) {
            File::delete($path);

            $user->update([
                'image' => ''
            ]);

            return 'success';
        }else {
            return 'not found';
        }
    }
    public function destmage(Request $request){
        $user = Auth::user();
     
        $path = public_path() . '/profiles/' . $user->image;

     
        if (File::exists($path)) {
            File::delete($path);

           
        }
        $user->update([
            'image' => ''
        ]);

        return 'success';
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
  public function cancel_google_two(){
    $user = Auth::user();
    $user->update([
        'googlefactor' => '0',
        'google2fa_secret' => null,
    ]);
    return redirect()->back()->with('success', "تم إلغاء التحقق");
  }

  public function settings_biometric(Request $request){
    $user = Auth::user();
    if ($request->status == 'enable') {
        $rawId = $request->rawId;
        if ($rawId) {
            $user->update([
                'enable_biometric' => 'on',
                'webauthn_id' => $rawId
            ]);
        }
    }elseif ($request->status == 'disable') {
        $user->update([
            'enable_biometric' => 'off',
            'webauthn_id' => ''
        ]);
    }
        
    return 1;

}

}
