<?php

namespace App\Apis\Helper;


class ApiConfig {


    public static function get_provider_url($type,$url)
    {
        $newUrl = $url;
        if ($type == 'A2zProviders') {

            $newUrl = 'https://api.'.$url.'/client/api';

        }elseif ($type == 'FoxeProviders') {

            $newUrl = 'https://'.$url.'/api';

        }elseif ($type == 'YasserProviders') {
            
            $newUrl = 'https://'.$url.'/api/clientApi';
        }

        return $newUrl;
    }
    
    public static function initializeApi($apiProvider)
    {
        if ($apiProvider->type != 'customApi') {
            $className = 'App\Apis\\' . ucfirst($apiProvider->type);
        } else {
            $className = 'App\Apis\\' . ucfirst($apiProvider->name);
        }
        if (class_exists($className)) {
            return new $className($apiProvider);
        }
        return null; 
    }
    

}
