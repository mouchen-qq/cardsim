<?php

namespace App\apis\a2zproviders;


class ApiA2zProviders {
    public $api_url;

    public $api_key; 

    public function __construct($api_url,$api_key) {
        $this->api_url = $api_url;
        $this->api_key = $api_key;
    }
    /** Get balance */
    public function balance()
    {
        return json_decode(
            $this->connect([
                'action' => 'profile',
            ])
        );
    }
    public function products()
    {
        $result = json_decode(
            $this->connect([
                'action' => 'products',
            ])
        ) ?? (object)[];
        if (isset($result->status)){
            return (object)[];
        }
        return $result;
    }
    
    public function createOrder($data)
    {
        return json_decode(
            $this->connect([
                'action' => 'newOrder/'.$data['code'].'/params?qty='.$data['qty'].'&playerID='.$data['playerID'],
            ])
        );
    }
    
    public function check_status($id)
    {
        return json_decode(
            $this->connect([
                'action' => 'check?orders='.$id,
            ])
        );
    }
    private function connect($post)
    {
        $ch = curl_init($this->api_url.'/'.$post['action']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 40);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "api-token: $this->api_key"
        ));
        $result = curl_exec($ch);
        if (curl_errno($ch) != 0 && empty($result)) {
            $result = false;
        }
        curl_close($ch);
        
        return $result;
    }
}
