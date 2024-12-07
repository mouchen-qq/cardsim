<?php

namespace App\apis;

use Illuminate\Support\Facades\Log;

class pubg
{
    protected $apiurl;
    protected $apitoken;

    public static function order($userid,$code)
    {
        $bot = get_custom_api_data('bot_pubg');
        $token =  $bot->token;//F5Z26KATCaWMcn8oF6s6HL08gH9wpD4Z
        $postData = array(
          'user_id' => $userid,
          'code' => $code 
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $bot->url . "/redeem");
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
          $bot = get_custom_api_data('bot_pubg');
          $token =  $bot->token;
          $postData = array(
            'email' => $email,
            'pass' => $pass
          );
          $ch = curl_init();
          curl_setopt($ch, CURLOPT_URL, $bot->url . "/login");//http://195.179.226.242:5000
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
          curl_setopt($ch, CURLOPT_HTTPHEADER, array(
              "Content-Type: application/json",
              "x-api-key: $token"
          ));
          curl_setopt($ch, CURLOPT_POSTFIELDS , json_encode($postData));

          $response = curl_exec($ch);
          $info = curl_getinfo($ch);
          curl_close($ch);
          Log::info(json_encode($response));
          $response = json_decode($response, true)['status'] ?? '';
          return $response;
    }
}
