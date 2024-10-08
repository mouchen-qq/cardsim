<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiOrderLog extends Model
{
    use HasFactory;

    /*

     * Table Name Specified

     */

     protected $table = 'orders_api_log';

     protected $fillable = [
         'order_id',
         'api_provider',
         'status',
         'message',
         'body',
         'response',
         'start_at',
         'end_at'
     ];

     protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

}
