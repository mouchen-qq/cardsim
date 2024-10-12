<?php
namespace App\Console\Commands;

use App\Models\Orders;
use App\Models\Smmproviders;
use App\Models\A2zproviders;
use Illuminate\Console\Command;
use App\apis\smsnumbers\smsnumbers;
use Illuminate\Support\Facades\Log;
use App\apis\apiproviders\apiproviders;
use App\apis\a2zproviders\ApiA2zProviders;
use App\apis\pubg;
use App\Models\ApiOrderLog;
use App\Models\JobOrders;

class CheckOrdersStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check status';

    /**
     * The console command description. 
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $jobOrders = JobOrders::whereNull('processed_at')->get();
        if (count($jobOrders) > 0) {
           $a2zproviders_array = a2zproviders_names();
           $smmproviders_array = providers_names();
           foreach( $jobOrders as $jobOrder ){
                $order = Orders::find($jobOrder->order_id);
              
                if (!$order || $order->status != 'pending') {
                    $jobOrder->delete();
                    continue;
                }
                if ($jobOrder->processed_at != null) {
                    continue;
                }
                $jobOrder->update([
                    'processed_at' => 'runing ...'
                ]);
                $status = 'pending';
                
                $smmproviders = Smmproviders::where('name',$order->provider_api)->first();

                if ($order->provider_api == 'xpcard') {//XPCARD API 
                   
                    $status = get_xpcard_status($order->api_orderid);
                  
                }elseif ($order->provider_api == 'roodcard') {
                  $status = get_roodcard_status($order->api_orderid);
                }elseif ($order->provider_api == 'mzg') {
                  $status = get_mzg_status($order->api_orderid);
                }elseif ($order->provider_api == 'foxegame') {
                  $status = get_foxegame_status($order->api_orderid);
                }elseif ($order->provider_api == 'smsactivate') {
                    
                    $smsactivate = get_custom_api_data('smsactivate');
                    $getstatus = smsnumbers::get_status($smsactivate->url,$smsactivate->token,$order->api_orderid);
                    
                    if ($getstatus == 'STATUS_CANCEL') {
                        $status = 'reject';
                    }elseif(str_contains($getstatus, ':')){//STATUS_OK:12957
                        $array = explode(":", $getstatus);
                        if ($array[0] == "STATUS_OK") {
                            $smscode = $array[1];
                            $status = 'completed';
                            
                            $order->update([
                                'number_smscode' => $smscode
                            ]);
                        }
                    }
                }elseif ($order->provider_api == 'smshub') {
                    $smshub = get_custom_api_data('smshub');
                    $getstatus = smsnumbers::get_status($smshub->url,$smshub->token,$order->api_orderid);
                    if ($getstatus == 'STATUS_CANCEL') {
                        $status = 'reject';
                    }elseif(str_contains($getstatus, ':')){//STATUS_OK:12957
                        $array = explode(":", $getstatus);
                        if ($array[0] == "STATUS_OK") {
                            $smscode = $array[1];
                            $status = 'completed';

                            $order->update([
                                'number_smscode' => $smscode
                            ]);
                        }
                    }
                }elseif (!empty($a2zproviders_array) && in_array($order->provider_api,$a2zproviders_array)) {
        
                    $a2zproviders = A2zproviders::where('name',$order->provider_api)->first();
                    $api = new ApiA2zProviders($a2zproviders->url,$a2zproviders->token);
                   
                    $result = $api->check_status($order->api_orderid);
                    if ($result->status == 'OK') {
                        $result = $result->data;
                        $result_status = $result[0]->status;

                         if ($result_status == 'wait') {
                            $status ='pending';
                        }elseif($result_status == 'accept'){
                            $status ='completed';  
                        }elseif($result_status == 'reject'){
                            $status ='reject';  
                        }else{
                            $status ='processing';  
                        }
                    }
                }elseif (!empty($smmproviders_array) && in_array($order->provider_api,$smmproviders_array)) {
        
                    $api = new apiproviders($smmproviders->url,$smmproviders->token);
                   
                    $result = $api->status($order->api_orderid);//"order": 5000000374
                
                    if (!empty($result->status)) {
                        if ($result->status == 'Canceled') {
                            $status = 'reject';
                        }elseif($result->status == 'Completed' || $result->status == 'Partial'){
                            $status = 'completed';
                        }
                    }
                }elseif ($order->provider_api == 'bot_pubg') {

                    $result = pubg::order($order->custom_field,$order->api_orderid);
                    Log::info(json_encode($result));
                    $status = json_decode($result, true)['status'] ?? '';
                    $message = json_decode($result, true)['message'] ?? '';

                    if ($status == "success") {

                        $status = 'completed';
        
                    }else if($status == "failed"){
        
                        $status = 'reject';
                    }

                    ApiOrderLog::create([
                        'order_id' => $order->id,
                        'status' => $status,
                        'message' => $message,
                        'body' => $order->code
                    ]);
                }

                if ($status == 'reject') {
                    order_reject($order);
                    $jobOrder->delete();
                }elseif ($status == 'completed') {
                    order_confirm($order);
                    $jobOrder->delete();
                }else {
                    $jobOrder->update([
                        'processed_at' => null
                    ]);
                }
           }
        }
    }
}
