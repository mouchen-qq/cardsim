<?php

namespace App\apis;

use Illuminate\Support\Facades\Log;

class pubg
{
  
    public static function order($userid,$code)
    {
        $token =  "F5Z26KATCaWMcn8oF6s6HL08gH9wpD4Z";
        $postData = array(
          'user_id' => $userid,
          'code' => $code
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://195.179.226.242:5000/redeem");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "x-api-key: $token"
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS , json_encode($postData));
        
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
      	//$response = json_decode($response, true)['status'] ?? '';
        return $response;
    }
    public static function login($email,$pass)
      {
          $token =  "F5Z26KATCaWMcn8oF6s6HL08gH9wpD4Z";
          $postData = array(
            'email' => $email,
            'pass' => $pass
          );
          $ch = curl_init();
          curl_setopt($ch, CURLOPT_URL, "http://195.179.226.242:5000/login");
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
          curl_setopt($ch, CURLOPT_HTTPHEADER, array(
              "Content-Type: application/json",
              "x-api-key: $token"
          ));
          curl_setopt($ch, CURLOPT_POSTFIELDS , json_encode($postData));

          $response = curl_exec($ch);
          $info = curl_getinfo($ch);
          curl_close($ch);
          $response = json_decode($response, true)['status'] ?? '';
          return $response;
    }
}
