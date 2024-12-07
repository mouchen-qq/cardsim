<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiOrderDetail extends Model
{
    use HasFactory;
    
    protected $table = 'api_order_details';
    
    protected $fillable = [
        'order_id',
        'order_merge_id',
        'api_provider',
        'api_order_id',
        'api_order_status',
        'api_order_status_default',
        'order_body',
        'api_order_data',
        'api_order_message'
    ];
}
