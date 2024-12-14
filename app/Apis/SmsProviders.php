<?php

namespace App\Apis;

use Exception;
use App\Models\ApiLog;
use Illuminate\Support\Facades\Log;

class SmsProviders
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
        $endpoint = 'stubs/handler_api.php?api_key='. $this->api_key .'&action=getBalance';
        $response = $this->connect($endpoint, 'GET', []);
        if (str_contains($response, ':')) {//ACCESS_BALANCE:50.79

            $array = explode(":", $response);
            $balance = $array[1];//50.79
         
        }else{
            $balance = 'غير متوفر';
        }

        return $balance ;
    }

    /**
     * Get list of products from the API
     *
     * @return array
     */
    public function getProducts(): array
    {
        $endpoint = 'stubs/handler_api.php?api_key='. $this->api_key .'&action=getCountries';
        return $this->makeRequest($endpoint, 'GET', [], false, function ($response) {
            
            $response = json_decode($response, true);
            if (!is_array($response)) {
                return [];
            }
            return array_map(function ($product) {
                return [ 
                    'id' => $product['id'] ?? null,
                    'name' => $product['eng'] ?? 'بدون إسم',
                    'price' => $product['price'] ?? 0,
                    'available' => $product['available'] ?? true,
                ];
            }, $response);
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
        $endpoint = 'stubs/handler_api.php?api_key='. $this->api_key .'&action=getNumber&service='.$data['service'].'&operator=any&country='.$data['country'];
        $apiData = [
            'order_id' => $data['order_id'],
            'body' => []
            
        ];

        return $this->makeRequest($endpoint, 'GET', $apiData, true, function ($response) {
         
            $api_order_id = '';
            $api_order_status = '';
            $api_data = '';
            //get data we need 
            if (str_contains($response, ':')) {
                $array = explode(":", $response);
                $api_order_id = $array[1] ?? '';//order id
                $api_order_status ='pending';
                $api_data = '+'. $array[2] ?? '';//number
            }
            
           // $status = $this->mapApiOrderStatus($api_order_status);    
        
            $data = [
                'api_order_id' => $api_order_id,
                'api_order_status' => $api_order_status,
                'api_order_status_default' => $api_order_status,
                'api_data' => $api_data,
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
     
        $endpoint ='stubs/handler_api.php?api_key='. $this->api_key .'&action=getStatus&id=' . $data['api_order_id'];

        $apiData = [
            'order_id' => $data['order_id'],//order id required for create api log
            'body' => [] //body for data
            
        ];
        
        return $this->makeRequest($endpoint, 'GET' , $apiData, true, function ($response) {
            $api_order_status = 'pending';
            $api_data = '';//for now there's no data on api
            $api_message = '';//for now there's no data on api

            if ($response == 'STATUS_CANCEL' || $response == 'WRONG_ACTIVATION_ID') {
                $api_order_status = 'reject';
            }elseif(str_contains($response, ':')){//STATUS_OK:12957
                $array = explode(":", $response);
                if ($array[0] == "STATUS_OK") {
                    $api_data = $array[1];
                    $api_order_status = 'completed';
                    
                    
                }
            }

            $returnData = [
                'api_order_status' => $api_order_status,
                'api_order_status_default' => $api_order_status,
                'api_data' => $api_data,
                'api_message' => $response,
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
            $result = $response;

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
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Acceot: application/json",
        ));

        $result = curl_exec($ch);
        if (curl_errno($ch) !== 0 && empty($result)) {
            $result = false;
        }
        curl_close($ch);
       // dd($result);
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
            'wait' => 'pending',
            'accept' => 'completed',
            'reject' => 'reject',
            default => 'pending',
        };
    }
}
