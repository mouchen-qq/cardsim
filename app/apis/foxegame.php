<?php

namespace App\apis;

use App\Models\Settings;

class foxegame {

    protected $apiurl;
    protected $apitoken;

    public function __construct()

    {
        //get api token
        $foxegame = get_custom_api_data('foxegame');
        
        $this->apiurl = $foxegame ? $foxegame->url : '';
        $this->apitoken = $foxegame ? $foxegame->token : '';

       
    }
    /** Get balance */
    public function getBalance()
    {
        return json_decode(
            $this->connect([
                'action' => 'balance',
            ])
        ,true) ?? 0;
    }
    public function getProducts()
    {
        return json_decode(
            $this->connect([
                'action' => 'products',
            ])
        ,true) ?? [];
    }
    
    public function createOrder($data)
    {
        return json_decode(
            $this->connect([
                'action' => 'new-order',
                'data' => $data
            ])
        );
    }
    
    public function getStatus($data)
    {
        return json_decode(
            $this->connect([
                'action' => 'order-details?order_id='.$data
            ])
        ,true);
    }
    private function connect($post)
    {
      
        $ch = curl_init($this->apiurl . '/' . $post['action']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,3);
        if (is_array($post) && !empty($post['data'])) {
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post['data']));
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: $this->apitoken"
        ));
        $result = curl_exec($ch);
        if (curl_errno($ch) != 0 && empty($result)) {
            $result = false;
        }
        curl_close($ch);
        
        return $result;
    }
}
