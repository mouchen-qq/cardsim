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
         'product_id',
         'content'
     ];

     public function product()
     {
 
         return $this->belongsTo(Products::class, 'product_id', 'id');
 
     }

}
