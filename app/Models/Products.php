<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

     /**

     * The attributes that are mass assignable.

     *

     * @var array

     */

    protected $fillable = [

        'company_id',
        'name', 
        'cost_price', 
        'profit_rate',
        'sale_price', 
        'selected_api', 
        'api_productid', 
        'api_number_service', 
        'api_number_country', 
        'status', 
        'visibility',
        'cities_visibility',
        'sortby',
        'selected_cities'

    ];

    protected $casts = [      
        'selected_cities' => 'array'
    ];
    public function company()
    {

        return $this->belongsTo('App\Models\Company', 'company_id', 'id');

    }

    public function orders()
    {

        return $this->hasMany('App\Models\Orders','product_id', 'id');

    }
    public function productcards()
    {

        return $this->hasMany('App\Models\ProductCards','product_id', 'id');

    }

    public function userprice()
    {
        return $this->hasMany(UserPrices::class,'product_id');
    }

}
