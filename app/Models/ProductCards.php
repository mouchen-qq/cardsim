<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCards extends Model
{
    use HasFactory;

    protected $fillable = [

        'product_id',
        'user_id',
        'code', 
        'used_in', 
        'status'

    ];
    
    protected $casts = [
        'used_in' => 'datetime'
    ];
    
    public function product()
    {

        return $this->belongsTo('App\Models\Products', 'product_id', 'id');

    }
    public function user()
    {

        return $this->belongsTo('App\Models\User', 'user_id', 'id');

    }

}
