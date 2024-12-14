<?php

namespace App\Apis\Helper;


class ApiCheckPlayer {


    public function check_player_name($type, $id)
    {
        $value = '';
        // if ($type == 'jwakerhamam') {
        //     $url = 'http://108.181.218.153:4007/jwakerhamam/'.$id;
        //     $response = $this->connect($url);
        //     $result = json_decode($response, true);
        
        //     if (isset($result['err']) && $result['err'] == false) {
        //         $value = $result['result'];
        //     }
        // }

        return $value;
    }
    
    private function connect(string $endpoint, string $method = 'GET', array $payload = [])
    {
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 40);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
        ));
        $result = curl_exec($ch);
        if (curl_errno($ch) !== 0 && empty($result)) {
            $result = false;
        }
        curl_close($ch);
        return $result;
    }
    

}
