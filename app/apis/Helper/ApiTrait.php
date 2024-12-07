<?php

namespace App\Apis\Helper;

use App\Apis\SmsProviders;
use App\Models\ApiOrderDetail;
use App\Models\ApiProvider;
use App\Models\JobOrder;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Log;

class ApiTrait {

    public static function new_api_order($order, $product, $quantity , $provider_selected = null) 
    {
        if ($provider_selected) {
            $product_default_provider = $provider_selected;
        }else{
            $product_default_provider = $product->productApi()->where('default', 'on')->where('status','on')->first();
            if (!$product_default_provider) { return; }
        }

        $order_uuid = $order->uuid;
       
        $provider = ApiProvider::where('name',$product_default_provider->provider_name)->first();
      
        if (!$provider) { return; }
         
        $api = ApiConfig::initializeApi($provider);

        if (!$api) { return; }

        $data = [//Make the default data for all apis
            'order_id' => $order->id,
            'order_uuid' => $order_uuid,
            'product_id' => $product_default_provider->provider_product_id,
            'quantity' => $quantity,
            'field' => $order->custom_field
        ];

        $apiOrder = $api->createOrder($data); //make the api order
        if ($apiOrder['api_order_id']) {
            ApiOrderDetail::create([//save the order api id and other data/
                'order_id' => $order->id,
                'api_provider' => $provider->name,
                'api_order_id' => $apiOrder['api_order_id'],
                'api_order_status' => $apiOrder['api_order_status'],
                'api_order_status_default' => $apiOrder['api_order_status_default'],
                'order_body' => '',
                'api_order_data' => $apiOrder['api_data'],
                'api_order_message' => $apiOrder['api_message'],
            ]);

            //if ($apiOrder['api_order_status'] == 'reject') {
                JobOrder::updateOrCreate(
                    ['order_id' => $order->id],
                    ['process_status' => null]
                );
            //}
        }
        
        //REJECT  MANAGE
        if ($product_default_provider->reject == 'off' && $apiOrder['api_order_status'] == 'reject') {//do not reject order if product api reject checkbox was off
            $apiOrder['api_order_status'] = 'pending';
        }
        //RESPONSE DATA  MANAGE
        if ($product_default_provider->reponde == 'on' && !empty($apiOrder['api_data'])) {//do not upload data when it not on
            $api_order_data = json_decode($apiOrder['api_data'], true) ?? $apiOrder['api_data'];

            if (is_array($api_order_data)) {
                foreach ($api_order_data as $value) {
                    if (!empty($value)) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'key' => '-',
                            'value' => $value
                        ]);
                    }
                }
            } elseif (is_string($api_order_data)) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'key' => '-',
                    'value' => $api_order_data
                ]);
            }
            
        }
        
        
        
        return $apiOrder;
    }
    
    public static function api_order_status($order, $LastOrderApiRequest)
    {
       // $LastOrderApiRequest = $order->apiOrderDetail()->latest()->first();

        if ($LastOrderApiRequest) { //if isset api order details so we can get the api order id
            
            if ($LastOrderApiRequest->api_order_status != 'pending') { return; } //if that last api request related by order was not pending on status that mean it rejected before

            $provider = ApiProvider::where('name', $LastOrderApiRequest->api_provider)->first();
            
            $api = ApiConfig::initializeApi($provider);
            if (!$api) { return; }
 
            $data = [//Make the default data for all apis
                'order_id' => $order->id,
                'api_order_id' => $LastOrderApiRequest->api_order_id
            ];
           
            $apiOrder = $api->getStatus($data);

            ApiOrderDetail::where('api_order_id',$LastOrderApiRequest->api_order_id)->update([
                'api_order_status' => $apiOrder['api_order_status'],
                'api_order_status_default' => $apiOrder['api_order_status_default'],
                'api_order_data' => $apiOrder['api_data'],
                'api_order_message' => $apiOrder['api_message'],
            ]);
            
            //REJECT CHECKBOX PRODICT API MANAGE
           
            $product_default_provider = $order->product->productApi()->where('provider_name', $LastOrderApiRequest->api_provider)->first();//we need fix this by add to api_order_detail prdocut_api id cause mybe we duplicate provider name on product apis
            
            if ($product_default_provider && $product_default_provider->reject == 'off' && $apiOrder['api_order_status'] == 'reject') {//do not reject order if product api reject checkbox was off
         
                $apiOrder['api_order_status'] = 'pending';
            }

            return $apiOrder;
        }
        
    }

    public static function new_api_number_order($order, $product, $quantity , $provider_selected = null) 
    {
        if ($provider_selected) {
            $product_default_provider = $provider_selected;
        }else{
            $product_default_provider = ApiProvider::where('name',$product->selected_api)->first();
            if (!$product_default_provider) { return; }
        }

        $order_uuid = $order->uuid;

        $provider = $product_default_provider;

        if (!$provider) { return; }

        $api = new SmsProviders($provider);
        if (!$api) { return; }

        if ($product->api_number_service != null && $product->api_number_country != null) {
           
            $data = [
                'order_id' => $order->id,
                'order_uuid' => $order_uuid,
                'service' => $product->api_number_service,
                'country' => $product->api_number_country
            ];

            $apiOrder = $api->createOrder($data); //make the api order

            if ($apiOrder['api_order_id'] && !empty($apiOrder['api_data'])) {
                ApiOrderDetail::create([//save the order api id and other data/
                    'order_id' => $order->id,
                    'api_provider' => $provider->name,
                    'api_order_id' => $apiOrder['api_order_id'],
                    'api_order_status' => $apiOrder['api_order_status'],
                    'api_order_status_default' => $apiOrder['api_order_status_default'],
                    'order_body' => '',
                    'api_order_data' => $apiOrder['api_data'],
                    'api_order_message' => $apiOrder['api_message'],
                ]);
    
                JobOrder::updateOrCreate(
                    ['order_id' => $order->id],
                    ['process_status' => null]
                );

                OrderItem::create([
                    'order_id' => $order->id,
                    'key' => '-',
                    'value' => $apiOrder['api_data'],
                ]);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'key' => 'waitingSms',
                    'value' => 'في إنتضار الرسالة ...',
                ]);
            }
            return $apiOrder;
        }
        
    }

    public static function api_number_order_status($order, $LastOrderApiRequest)
    {
       // $LastOrderApiRequest = $order->apiOrderDetail()->latest()->first();

        if ($LastOrderApiRequest) { //if isset api order details so we can get the api order id
            
            if ($LastOrderApiRequest->api_order_status != 'pending') { return; } //if that last api request related by order was not pending on status that mean it rejected before

            $provider = ApiProvider::where('name', $LastOrderApiRequest->api_provider)->first();
            
            $api = ApiConfig::initializeApi($provider);
            if (!$api) { return; }
 
            $data = [//Make the default data for all apis
                'order_id' => $order->id,
                'api_order_id' => $LastOrderApiRequest->api_order_id
            ];
           
            $apiOrder = $api->getStatus($data);

            ApiOrderDetail::where('api_order_id',$LastOrderApiRequest->api_order_id)->update([
                'api_order_status' => $apiOrder['api_order_status'],
                'api_order_status_default' => $apiOrder['api_order_status_default'],
                'api_order_data' => $apiOrder['api_data'],
                'api_order_message' => $apiOrder['api_message'],
            ]);
            
            if ($apiOrder['api_order_status'] == 'completed') {
                OrderItem::where('order_id',$order->id)->where('key','waitingSms')->update([
                    'value' => $apiOrder['api_data']
                ]);
            }elseif ($apiOrder['api_order_status'] == 'reject') {
                OrderItem::where('order_id',$order->id)->where('key','waitingSms')->update([
                    'value' => 'تم رفض الطلب'
                ]);
            }

            return $apiOrder;
        }
        
    }

}
