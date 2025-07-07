<?php

namespace App\Apis;

use Exception;
use App\Models\ApiLog;
use Illuminate\Support\Facades\Log;

class A2zProviders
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
        return $this->makeRequest('profile', 'GET', [], false, function ($response) {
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
        return $this->makeRequest('products', 'GET', [], false, function ($response) {
            if (!is_array($response)) {
                return [];
            }

            return array_map(function ($product) {
                return [ 
                    'id' => $product['id'] ?? null,
                    'name' => $product['name'] ?? 'بدون إسم',
                    'price' => $product['price'] ?? 0,
                    'available' => $product['available'] ?? true,
                ];
            }, $response);
        });
    }

     /**
     * Get list of products from the API
     *
     * @return array
     */
    public function getProduct($id): array
    {
        return $this->makeRequest('products?products_id='.$id, 'GET', [], false, function ($response) {
            if (!is_array($response)) {
                return [];
            }

            return array_map(function ($product) {
                return [ 
                    'id' => $product['id'] ?? null,
                    'name' => ($product['name'] ?? '') . ' - ' . ($product['category_name'] ?? '') ?? 'بدون إسم',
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
        $endpoint = 'newOrder/'.$data['product_id'].'/params?qty='.$data['quantity'].'&playerID='.$data['field'].'&order_uuid='.$data['order_uuid'];
        $apiData = [
            'order_id' => $data['order_id'],
            'body' => []
            
        ];

        return $this->makeRequest($endpoint, 'GET', $apiData, true, function ($response) {
            
            //get data we need 
            $api_order_id = $response['data']['order_id'] ?? '';
            $api_order_status = $response['data']['status'] ?? '';
            $api_data = '';
            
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
     
        $endpoint ='check?orders=' . $data['api_order_id'];

        $apiData = [
            'order_id' => $data['order_id'],//order id required for create api log
            'body' => [] //body for data
            
        ];
        
        return $this->makeRequest($endpoint, 'GET' , $apiData, true, function ($response) {
            
            $api_order_status = $response['data'][0]['status'] ?? '';

            $status = $this->mapApiOrderStatus($api_order_status);    

            $api_data = '';//for now there's no data on foxprovider api
            $api_message = '';//for now there's no data on foxprovider api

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
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "api-token: $this->api_key"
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
