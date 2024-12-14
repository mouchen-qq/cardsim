<?php

namespace App\َApis;
use Illuminate\Support\Facades\Log;


class CheckPlayer
{
    public static function pubg($userid)
    {
        $token =  "1e00aeedd3e7247b6899f54abd6ad901";
        $postData = array(
            'player_id' => $userid,
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://89.116.23.98:5001/pubg_id");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "X-API-Key: $token"
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS , json_encode($postData));
        
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        $response = json_decode($response, true)['player_name'] ?? '';
        return $response;
    }
    public static function freefire($userid)
    {
        $token =  "1e00aeedd3e7247b6899f54abd6ad901";
        $postData = array(
            'player_id' => $userid,
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://89.116.23.98:5001/freefire_id");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "X-API-Key: $token"
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS , json_encode($postData));
        
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        $response = json_decode($response, true)['nickname'] ?? '';
        return $response;
    }
  public static function likee($userid)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://pay.like.video/live/pay/App_entrance/likeidInfoH5?likeid=$userid");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
        ));
        
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
    
        $result = json_decode($response, true) ?? '';
        if (!empty($result)) {
            $response = $result['result'] == 0 ? $result['userinfo']['nick_name'] : '';
        }else{
            $response = '';
        }
        ['result'] ?? '';
        return $response;
    }
    public static function bigolive($userid)
    {
       
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://mobile.bigo.tv/pay-bigolive-tv/quicklyPay/getUserDetail?bigoId=$userid&isFromApp=0");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
        ));
        
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        $result = json_decode($response, true) ?? '';
        if (!empty($result)) {
            $response = $result['result'] == 0 ? $result['data']['nick_name'] : '';
        }else{
            $response = '';
        }
        return $response;
    }
     public static function hiya($userid)
    {
        
        $postData = array(
            'show_id' => $userid,
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://h5.mehiya.com/live/pay/get_member_info");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS , json_encode($postData));
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        $result = json_decode($response, true) ?? '';
        if (!empty($result)) {
            $response = $result['ret'] == 1 ? $result['data']['name'] : '';
        }else{
            $response = '';
        }
        return $response;
    }
   
}
