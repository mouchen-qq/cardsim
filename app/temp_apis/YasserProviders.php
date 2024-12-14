<?php

namespace App\Apis;

use Exception;
use App\Models\ApiLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class YasserProviders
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
        $endpoint = 'balance';
        return $this->makeRequest($endpoint, 'GET', [], false, function ($response) {
            return $response['user']['balance'] ?? 'غير متوفر';
        });
    }

    /**
     * Get list of products from the API
     *
     * @return array
     */
    public function getProducts(): array
    {
        $endpoint = 'products';
        return $this->makeRequest($endpoint, 'GET', [], false, function ($response) {
            if (!is_array($response['products'])) {
                return [];
            }

            return array_map(function ($product) {
                return [ 
                    'id' => $product['id'] ?? null,
                    'name' => $product['name'] ?? 'بدون إسم',
                    'price' => $product['price'] ?? 0,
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
        //$uuid = Str::uuid();
        $endpoint = 'requestorder/'.$data['product_id'].'/params?qty='.$data['quantity'].'&playeriD='.$data['field'].'&order_uuid='.$data['order_uuid'];
        $apiData = [
            'order_id' => $data['order_id'],
            'body' => []
            
        ];

        return $this->makeRequest($endpoint, 'GET', $apiData, true, function ($response) {
            
            //get data we need 
            
          //get data we need 
          $api_order_id = $response['data']['order']['id'] ?? '';
          $api_order_status = $response['data']['order']['status'] ?? '';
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
     
        $endpoint = 'checkorders?orders=['.$data['api_order_id'].']';

        $apiData = [
            'order_id' => $data['order_id'],//order id required for create api log
            'body' => [] //body for data
            
        ];
        
        return $this->makeRequest($endpoint, 'GET' , $apiData, true, function ($response) {
            
            $api_order_status = $response[0]['status'] ?? '';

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
        $maxRetries = 5; // Maximum number of retries
        $retryCount = 0; // Initialize retry counter
        $result = null; // Initialize result variable
    
        do {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
            curl_setopt($ch, CURLOPT_TIMEOUT, 40);
    
            if ($method === 'POST') {
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            }
    
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Content-Type: application/json",
                "api-token: $this->api_key"
            ));
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)');
    
            // Execute the cURL request
            $result = curl_exec($ch);
    
            // Check for cURL errors
            if (curl_errno($ch) !== 0) {
                // Handle error (optional: log or throw an exception)
                $result = false;
            }
    
            curl_close($ch);
    
            // Increment retry counter
            $retryCount++;
    
            // Sleep before retrying if the result is null or false
            if ($result === null || $result === false) {
                sleep(2); // Wait for 2 seconds before retrying (adjust as needed)
            }
    
        } while (($result === null || $result === false) && $retryCount < $maxRetries);
    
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
            'rejected' => 'reject',
            default => 'pending',
        };
    }
}
