<?php
namespace App\Console\Commands;

use App\Models\Orders;
use Illuminate\Console\Command;
use App\Apis\Helper\ApiTrait;
use App\Models\JobOrder;
use App\Models\MergeOrders;
use Illuminate\Support\Facades\Log;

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
        $jobOrders = JobOrder::all();
      
        if(count($jobOrders) > 0) {
            foreach( $jobOrders as $jobOrder ){

                $order = Orders::find($jobOrder->order_id);

                if ($order->status != 'pending') {//some orders mybe handle by admin so delete from job
                    $jobOrder->delete();
                    continue;
                }
                if ($jobOrder->process_status != null) {// some order handling right now so do not handle again just skip it
                    continue;
                }
                $jobOrder->update([
                    'process_status' => 'runing'//make order runing
                ]);

                //API GET STATUS
                
                $LastOrderApiRequest = $order->apiOrderDetail()->latest()->first();

                if ($order->type == 'apis') {
                    $response = ApiTrait::api_order_status($order, $LastOrderApiRequest);
                    $status = $response['api_order_status'] ?? 'pending';
                }elseif ($order->type == 'numbers') {
                    $response = ApiTrait::api_number_order_status($order, $LastOrderApiRequest);
                    $status = $response['api_order_status'] ?? 'pending';
                }

                

                /*
                    we need order add data ??
                */
       
                if ($status == 'reject') {

                    order_reject($order);
                    $jobOrder->delete();

                }elseif ($status == 'completed') {

                    order_confirm($order);
                    $jobOrder->delete();

                }else{
                    $jobOrder->update([
                        'process_status' => null
                    ]);
                }

            }
        }
        
        
    }
  
}
