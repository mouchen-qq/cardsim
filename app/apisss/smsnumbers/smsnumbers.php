<?php

namespace App\apis\smsnumbers;

use App\Models\Settings;

class smsnumbers {
    public static function getBalance($provider,$token){
        
        $ch = curl_init();        
        curl_setopt($ch, CURLOPT_URL, "$provider/stubs/handler_api.php?api_key=$token&action=getBalance");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,5);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        $data = curl_exec($ch);
        curl_close($ch);
        if (str_contains($data, ':')) {//ACCESS_BALANCE:50.79

            $array = explode(":", $data);//
            $balance = $array[1];//50.79
         
        }else{
            $balance = 0; 
        }
        $d = $balance;
        return $d;
    }  
    public static function get_country($provider,$token){
        
        $ch = curl_init();        
        curl_setopt($ch, CURLOPT_URL, "$provider/stubs/handler_api.php?api_key=$token&action=getCountries");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,5);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        $data = curl_exec($ch);
        curl_close($ch);
        $d = json_decode($data,true) ?? [];
        return $d;
    }  
    public static function buy_number($provider,$token,$service,$country){//ACCESS_NUMBER:000000:21266666666666
        
        $ch = curl_init();        
        curl_setopt($ch, CURLOPT_URL, "$provider/stubs/handler_api.php?api_key=$token&action=getNumber&service=$service&operator=any&country=$country");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,5);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        $result = curl_exec($ch);
        curl_close($ch);
   
        return $result;
    } 
    public static function get_status($provider,$token,$id){
         $ch = curl_init();        
         curl_setopt($ch, CURLOPT_URL, "$provider/stubs/handler_api.php?api_key=$token&action=getStatus&id=$id");
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
         curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,5);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
         $result = curl_exec($ch);
         curl_close($ch);
         return $result;
     }  



}


