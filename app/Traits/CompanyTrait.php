<?php

namespace App\Traits;


Trait CompanyTrait  
{
    public function isVisibleFor($type)
    {
        return in_array($type, $this->visibility) || !in_array($type,['distributor','customer']);
    }  
    public function scopeVisible($query, $type)
    {
        return in_array($type,['distributor','customer']) ? $query->whereJsonContains('visibility', $type) : $query;
    }
  
}
 