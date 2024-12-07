<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductApi extends Model
{
    use HasFactory;

    protected $table = 'product_apis';
    
    protected $fillable = [

        'product_id',
        'provider_name',
        'provider_product_id',
        'provider_product_name', 
        'panel_api_for_quantity',
        'price', 
        'available', 
        'default', 
        'status', 
        'reponde', 
        'reject'

    ];

 
}
