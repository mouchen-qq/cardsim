<?php 

namespace App\apis;

use App\Models\Settings;
use Hamcrest\Type\IsNumeric;

class xpcard {

    protected $apiurl;
    protected $apitoken;

    public function __construct()

    {
        //get api token
        $xpcard = get_custom_api_data('xpcard');

        $this->apiurl = $xpcard ? $xpcard->url : '';
        $this->apitoken = $xpcard ? $xpcard->token : '';

        //check if connected
        $checapi = $this->checkapi($this->apitoken);
        if ($checapi != 'success') {
            $this->apitoken = false;
        }
    }

    public function checkapi($api) {
        //token 
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://xp-card.com/api/check-api?api_key=$api");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,5);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            //Required
            "Accept: application/json"
        ));

        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        $response = json_decode($response,true)['result'] ?? '';
        return $response;
    }
    public function getBalance()
    {
        if ($this->apitoken) {
            $token = $this->apitoken;
            $ch = curl_init();
    
            curl_setopt($ch, CURLOPT_URL, "https://xp-card.com/api/check-balance?api_key=$token");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                //Required
                "Accept: application/json"
            ));
            $response = curl_exec($ch);
            $info = curl_getinfo($ch);
            curl_close($ch);
            $b = json_decode($response, true)['balance'] ?? 0;
            $b = is_numeric($b) ? number_format($b, 2) : 0;
            return $b; 
        }
        return 0; 
        
    }
    public function getProducts() {
        
        if ($this->apitoken) {
            $token = $this->apitoken;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://xp-card.com/api/products");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Content-Type: application/json",
                "api-token: $token"
            ));

            $response = curl_exec($ch);
            $info = curl_getinfo($ch);
            curl_close($ch);
            $products=json_decode($response, true)['products'] ?? array();
            return $products;
        }
        return array();
    }
    public function createOrder($code, $playerid,$qty) {
        if ($this->apitoken) {
            $token = $this->apitoken;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://xp-card.com/api/create-order?api_key=$token&product_id=$code&quantity=$qty&alt=$playerid");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Accept: application/json"
            ));
    
            $response = curl_exec($ch);
            $info = curl_getinfo($ch);
            curl_close($ch);
    
            return $response;
        }
        return false;
    }
    public function getStatus($id)
    {
        $token = $this->apitoken;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://xp-card.com/api/order-details?api_key=$token&order_id=$id");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Accept: application/json"
        ));
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);

        return $response;
    }
    
    public function checkplayer($player,$type)
    {
        $token = $this->apitoken;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://xp-card.com/api/check-player?api_key=$token&playerid=$player&type=$type");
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