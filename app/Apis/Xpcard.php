<?php

namespace App\Apis;

use Exception;
use App\Models\ApiLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Xpcard
{
    private $api_url;
    private $api_key;
    private $api_name;
 
    public function __construct($apiProvider) {

        $this->api_url = $apiProvider->url; 
        $this->api_key = $apiProvider->token;
        $this->api_name = $apiProvider->name;

    }
    
    /**
     * Get balance from the API
     *
     * @return string
     */
    public function getBalance(): string
    {
        $endpoint = 'check-balance?api_key='.$this->api_key;
        return $this->makeRequest($endpoint, 'POST', [], false, function ($response) {
            return $response['balance'] ?? 'غير متوفر';
        });
    }

    /**
     * Get list of products from the API
     *
     * @return array
     */
    public function getProducts(): array
    {
        $endpoint = 'products?api_key='.$this->api_key;
        return $this->makeRequest($endpoint, 'POST', [], false, function ($response) {
            if (!is_array($response)) {
                return [];
            }

            return array_map(function ($product) {
                return [ 
                    'id' => $product['id'] ?? null,
                    'name' => $product['name'] ?? 'بدون إسم',
                    'price' => $product['sale_price'] ?? 0,
                    'available' => $product['available'] ?? true,
                ];
            }, $response['products']);
        });
    }

    /**
     * Create a new order in the API
     * 
     * @param array $data
     * @return mixed
     */
    public function createOrder(array $data)
    {
        $endpoint = 'create-order?api_key='.$this->api_key .'&product_id='.$data['product_id'].'&quantity='.$data['quantity'].'&alt='.$data['field'];
        $apiData = [
            'order_id' => $data['order_id'],
            'body' => []
            
        ];

        return $this->makeRequest($endpoint, 'POST', $apiData, true, function ($response) {
            
            //get data we need 
            
          //get data we need 
          $api_order_id = $response['order_id'] ?? '';
          $api_order_status = $response['result'] ?? '';
          $api_data = $response['order_data'] ?? '';
          
          $status = $this->mapApiOrderStatus($api_order_status);    
      
          $data = [
              'api_order_id' => $api_order_id,
              'api_order_status' => $status,
              'api_order_status_default' => $api_order_status,
              'api_data' => is_array($api_data) ? json_encode($api_data) : $api_data,
              'api_message' => '',
          ];
         
          return $data;
        });
    }

    /**
     * Get the status of an order
     *
     * @param int $id
     * @return mixed
     */
    public function getStatus(array $data)
    {   
     
        $endpoint = 'order-details?api_key='.$this->api_key .'&order_id='.$data['api_order_id'];

        $apiData = [
            'order_id' => $data['order_id'],//order id required for create api log
            'body' => [] //body for data
            
        ];
        
        return $this->makeRequest($endpoint, 'POST' , $apiData, true, function ($response) {
            
            $api_order_status = $response['items']['status'] ?? 'pending';
            $status = $this->mapApiOrderStatus($api_order_status);    

            $api_data = '';//for now there's no data on dip api
            $api_message = '';//for now there's no data on dip api

            $returnData = [
                'api_order_status' => $status,
                'api_order_status_default' => $api_order_status,
                'api_data' => is_array($api_data) ? json_encode($api_data) : $api_data,
                'api_message' => $api_message,
            ];
            
            return $returnData;
        });
    }

    /**
     * Centralized API request handling with logging and error management
     *
     * @param string $endpoint
     * @param string $method
     * @param array $payload
     * @param callable|null $callback
     * @return mixed
     */
    private function makeRequest(string $endpoint, string $method, array $payload, $logIt = false, callable $callback = null)
    {
        try {
            // Execute API call
            $response = $this->connect($endpoint, $method, $payload['body'] ?? []);

            // Decode JSON response
            $result = json_decode($response, true);

            // Log the request and response
            if ($logIt ) {
                $this->logApiRequest($endpoint, $method, $payload, $result, $response);
            }

            // If there's a custom callback, use it to process the response
            if ($callback) {
                return call_user_func($callback, $result);
            }

            return $result;
        } catch (Exception $e) {
            // Log the error
            $this->logApiError($endpoint, $method, $payload, $e->getMessage());

            // Handle errors gracefully
            return [];
        }
    }

    /** 
     * Make an HTTP request to the API
     *
     * @param string $endpoint
     * @param string $method
     * @param array $payload
     * @return string|false
     */
    private function connect(string $endpoint, string $method, array $payload = [])
    {
        $url = $this->api_url . '/' . $endpoint;
   
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 40);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Accept: application/json"
        ));
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)');
        $result = curl_exec($ch);
        if (curl_errno($ch) !== 0 && empty($result)) {
            $result = false;
        }
        curl_close($ch);
        //dd($result);
        return $result;
    }

    /**
     * Log API requests and responses
     *
     * @param string $endpoint
     * @param string $method
     * @param array $requestPayload
     * @param array|null $responsePayload
     * @param string $rawResponse
     */
    private function logApiRequest(string $endpoint, string $method, array $requestPayload, $responsePayload, string $rawResponse)
    {
        try {
            ApiLog::create([
                'order_id' => $requestPayload['order_id'] ?? null,
                'external_service' => $this->api_name,
                'endpoint' => $this->api_url . '/' . $endpoint,
                'http_method' => $method,
                'request_payload' => isset($requestPayload['body']) ? json_encode($requestPayload['body']) : null,
                'response_payload' => json_encode($responsePayload),
            ]);
        } catch (Exception $e) {
            Log::error('Failed to log API request: ' . $e->getMessage());
        }
    }

    /**
     * Log API errors
     *
     * @param string $endpoint
     * @param string $method
     * @param array $requestPayload
     * @param string $errorMessage
     */
    private function logApiError(string $endpoint, string $method, array $requestPayload, string $errorMessage)
    {
        try {
            ApiLog::create([
                'order_id' => $requestPayload['order_id'] ?? null,
                'external_service' => $this->api_name,
                'endpoint' => $this->api_url . '/' . $endpoint,
                'http_method' => $method,
                'request_payload' => isset($requestPayload['body']) ? json_encode($requestPayload['body']) : null,
                'response_payload' => null,
                'error_message' => $errorMessage,
            ]);
        } catch (Exception $e) {
            Log::error('Failed to log API error: ' . $e->getMessage());
        }
    }

    protected function mapApiOrderStatus(string $apiOrderStatus): string //this the map foxprovider status 
    {
        return match ($apiOrderStatus) {
            'success' => 'pending',
            'completed' => 'completed',
            'error' => 'reject',
            default => 'pending',
        };
    }

    public function checkplayer($player,$type)
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->api_url . '/check-player?api_key='.$this->api_key .'&playerid='.$player.'&type='.$type);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Accept: application/json"
        ));
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        $response = json_decode($response, true)['name'] ?? '';
        return $response;
    }
}
