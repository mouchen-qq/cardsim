<?php 

namespace App\apis;

use App\Models\Settings;
use Hamcrest\Type\IsNumeric;

class roodcard {

    protected $apiurl;
    protected $apitoken;

    public function __construct()

    {
  
        //get api token
        $roodcard = get_custom_api_data('roodcard');

        $this->apiurl = $roodcard ? $roodcard->url : '';
        $this->apitoken = $roodcard ? $roodcard->token : '';

       
    }

    public function checkapi($api) {
        //token 
         $ch = curl_init('https://roodcard.com/api/check-api');
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
         curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,3);
         curl_setopt($ch, CURLOPT_POST, TRUE);
        
         curl_setopt($ch, CURLOPT_HTTPHEADER, array(
             "Content-Type: application/json",
             "Authorization: $api"
         ));
         $response = curl_exec($ch);
         if (curl_errno($ch) != 0 && empty($result)) {
             $response = false;
         }
         curl_close($ch);
        
        $response = json_decode($response,true)['result'] ?? '';
        return $response;
    }
    public function getBalance() {
      
            $token = $this->apitoken;

            $ch = curl_init('https://roodcard.com/api/balance');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Content-Type: application/json",
                "Authorization: $token"
            ));

            $response = curl_exec($ch);
            curl_close($ch);
            $products=json_decode($response, true)['balance'] ?? array();
            return $products;

    }
    public function getProducts() {
        
  
            $token = $this->apitoken;

            $ch = curl_init('https://roodcard.com/api/products');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Content-Type: application/json",
                "Authorization: $token"
            ));

            $response = curl_exec($ch);
            curl_close($ch);
            $products=json_decode($response, true)['products'] ?? array();
            return $products;

    }
    public function createOrder($code, $playerid,$qty) {

 
            $token = $this->apitoken;
           
            
            $ch = curl_init();
      
            $ch = curl_init();
             curl_setopt($ch, CURLOPT_URL, "https://roodcard.com/api/create-order?product=$code&quantity=$qty&custom_field=$playerid");
             curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
             curl_setopt($ch, CURLOPT_POST, TRUE);
             curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Accept: application/json",
                "Authorization: $token"
             ));
        
    
             $response = curl_exec($ch);
             $info = curl_getinfo($ch);
             curl_close($ch);
    
             return $response;
   
    }
    public function getStatus($id)
    {
        $token = $this->apitoken;
        
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://roodcard.com/api/order-details?order_id=$id");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Accept: application/json",
            "api-token: $token"
        ));
    
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);

        return $response;
    }
    

}   