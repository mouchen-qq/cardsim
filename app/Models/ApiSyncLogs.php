<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiSyncLogs extends Model
{
    use HasFactory;

    /*

     * Table Name Specified

     */

     protected $table = 'api_sync_logs';

     protected $fillable = [
         'api_provider',
         'product_name',
         'price_before',
         'price_after',
         'status_before',
         'status_after'
     ];

}
