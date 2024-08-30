<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vouchers extends Model
{
    use HasFactory;

    /**

     * The attributes that are mass assignable.

     *

     * @var array
 
     */

     protected $fillable = [

        'buyer_id',
        'type',
        'user_id',
        'code', 
        'amount', 
        'used_in', 
        'prev_balance', 
        'new_balance', 
        'status'

    ];

  protected $casts = [
        'used_in' => 'datetime'
    ];
    public function user()
    {

        return $this->belongsTo('App\Models\User', 'user_id', 'id');

    }
    public function dist()
    { 

        return $this->belongsTo('App\Models\User', 'buyer_id', 'id');

    }    

}
