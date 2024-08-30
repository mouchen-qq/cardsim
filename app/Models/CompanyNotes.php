<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyNotes extends Model
{
    use HasFactory;

    /*

     * Table Name Specified

     */

     protected $table = 'company_notes';

     /**

     * The attributes that are mass assignable.

     *

     * @var array

     */

    protected $fillable = [

        'companies_id','text', 'type',

    ];

    protected $casts = [      
        'companies_id' => 'array'
    ];

    

}   
