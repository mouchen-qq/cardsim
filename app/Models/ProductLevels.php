<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductLevels extends Model
{
    use HasFactory;

    /*

     * Table Name Specified

     */

    protected $table = 'product_levels';


    protected $fillable=[
        'product_id',
        'level_id',
        'level_type',
        'level_price'
    ];

}
