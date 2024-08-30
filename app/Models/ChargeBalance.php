<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChargeBalance extends Model
{
    use HasFactory;

    /*

     * Table Name Specified

     */

     protected $table = 'charge_balance';

    /**

     * The attributes that are mass assignable.

     *

     * @var array
 
     */

     protected $fillable = [

        'user_id',
        'tracking',
        'amount', 
        'prevbalance', 
        'new_balance', 
        'type', 
        'notes'

    ];


    public function user()
    {

        return $this->belongsTo('App\Models\User', 'user_id', 'id');

    }

}
