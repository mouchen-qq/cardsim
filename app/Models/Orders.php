<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;


    /**

     * The attributes that are mass assignable.

     *

     * @var array 
 
     */

     protected $fillable = [

        'user_id',
        'product_id', 
        'tracking',
        'price', 
        'quantity',
        'total', 
        'profit', 
        'prev_balance', 
        'new_balance', 
        'custom_field',
        'api_orderid',
        'api_orderdata',
        'number_smscode',
        'status',
        'reject_reason',
        'dist_profit',
        'notes',
        'dist_id',
        'field_name',
        'by_api',
        'type',
        'provider_api'

    ];


    public function product()
    {

        return $this->belongsTo('App\Models\Products', 'product_id', 'id');

    }

    public function user()
    {

        return $this->belongsTo('App\Models\User', 'user_id', 'id')->withDefault();

    }

    protected $casts = [      
        'result_cards' => 'array'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class,'order_id');
    }

    public function apiLogs()
    {
        return $this->hasMany(ApiLog::class,'order_id');
    }

    public function apiOrderDetail()
    {
        return $this->hasMany(ApiOrderDetail::class,'order_id');
    }

}
