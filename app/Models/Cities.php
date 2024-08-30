<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cities extends Model
{
    use HasFactory;

    /*

     * Table Name Specified

     */

     protected $table = 'cities';

     /**

     * The attributes that are mass assignable.

     *

     * @var array

    */

    protected $fillable = [
        'name', 
    ];
}
