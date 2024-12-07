<?php

namespace App\Http\Controllers\admin;

use App\Apis\Helper\ApiConfig;
use Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ApiLog;
use App\Models\ApiProvider;
use App\Models\JobOrder;

class ApiProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any',ApiProvider::class);
        $providers = ApiProvider::all()->groupBy('type');
    
        return view('admin.apiproviders.index',compact('providers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create',ApiProvider::class);
        return view('admin.apiproviders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'url'=>'required',
            'token'=>'required',
            'type'=>'required',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
            
            $url = rtrim($request->url,"/");
            //$url = ApiConfig::get_provider_url($request->type,$request->url); //to get url just from name
            

            $apiProvider = ApiProvider::create([
                'name'=>$request->name,
                'url'=> $url,
                'token'=>$request->token,
                'type'=>$request->type,
            ]);
            if ($apiProvider) {
               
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
        $provider = ApiProvider::find($id);
        $this->authorize('update',$provider);
        
        if ($provider) {
            return view('admin.apiproviders.edit',compact('provider'));
        }
        return redirect()->route('admin.apiproviders.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $apiProvider = ApiProvider::find($id);
        $this->authorize('update',$apiProvider);

        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'url'=>'required',
            'token'=>'required',
            'type'=>'required',

        ]);
        if ($validator->fails()) {

            $msg = '';

            $msg = $validator->errors();

            $ret['msg'] = 'warning';

            $ret['message'] = $msg;
            
            return response()->json($ret);

        }else{
        
            $update = $apiProvider->update([
                'name'=>$request->name,
                'url'=> rtrim($request->url,"/"),
                'token'=>$request->token,
                'status'=>$request->status,
                'type'=>$request->type,
                'sync_price_status'=>$request->sync_price_status,
                'log_status'=>$request->log_status,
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
        $apiProvider = ApiProvider::find($id);
        $this->authorize('delete',$apiProvider);
        if ($apiProvider) {
            $apiProvider->delete();

            return response()->json(['msg' => 'success', 'message' => 'good']);
        }
        return response()->json(['msg' => 'error', 'message' => 'notGood']);
    }

    public function getBalance(Request $request)
    {
        $apiProvider = ApiProvider::find($request->api);
        if ($apiProvider) {

            $api = ApiConfig::initializeApi($apiProvider);

            $balance = $api->getBalance();

            return response()->json(['msg' => 'success', 'message' => $balance]);
        }
        return response()->json(['msg' => 'warning', 'message' => 'error']);
    }
    
    public function change_provider_log_status(Request $request)
    {
        $provider = ApiProvider::find($request->id);

        if ($provider) {
            $provider->update([
                'log_status' => $provider->log_status == 'active' ? 'inactive' : 'active'
            ]);
        }
        return response()->json(['msg' => 'success', 'message' => '1']);
    }


    public function get_the_token(Request $request)
    {
        $provider = ApiProvider::find($request->id);

        if ($provider) {
            return response()->json(['msg' => 'success', 'message' => $provider->token]);
        }
        return response()->json(['msg' => 'error', 'message' => '1']);
    }

    
    public function logs(Request $request)
    {
        $apiLogs = ApiLog::query();

        $empty_filter =false;
        if ($request->has('filer_search')) {
            $value = $request->filer_search;
            if (!empty($value)) {
                $apiLogs->where('external_service', 'LIKE', '%'.$value.'%')
                        ->orWhere('response_payload', 'LIKE', '%'.$value.'%')
                        ->orWhere('request_payload', 'LIKE', '%'.$value.'%')
                        ->orWhere('endpoint', 'LIKE', '%'.$value.'%');
            }
        }

        $apiLogs = $apiLogs->latest()->paginate(200);
        return view('admin.apiproviders.logs',compact('apiLogs'));
    }
    
    public function apis_cron_job_logs(Request $request)
    {
        $cronJob = JobOrder::latest()->get();
        return view('admin.apiproviders.cronJob',compact('cronJob'));
    }
}
