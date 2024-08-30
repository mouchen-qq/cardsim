<?php

namespace App\apis;

use App\Models\Settings;

class mzg {

    protected $apiurl;
    protected $apitoken;

    public function __construct()

    {
        //get api token
        $mzg = get_custom_api_data('mzg');
        
        $this->apiurl = $mzg ? $mzg->url : '';
        $this->apitoken = $mzg ? $mzg->token : '';

       
    }
    /** Get balance */
    public function getBalance()
    {
        return json_decode(
            $this->connect([
                'action' => 'users/me',
            ])
        ,true) ?? 0;
    }
    public function getProducts()
    {
        return json_decode(
            $this->connect([
                'action' => 'products/my',
            ])
        ,true) ?? [];
    }
    
    public function createOrder($data)
    {
        return json_decode(
            $this->connect([
                'action' => 'orders/request-order?product_id='.$data['product_id'].'&user_id='.$data['user_id'].'&quantity='.$data['quantity'],
                'data' => $data
            ])
        );
    }
    
    public function getStatus($data)
    {
        return json_decode(
            $this->connect([
                'action' => 'orders/'.$data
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
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Bearer $this->apitoken"
        ));
        $result = curl_exec($ch);
        if (curl_errno($ch) != 0 && empty($result)) {
            $result = false;
        }
        
        curl_close($ch);
           
        return $result;
    }
}
