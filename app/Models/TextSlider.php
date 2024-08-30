<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TextSlider extends Model
{
    use HasFactory;

    /*

     * Table Name Specified

     */

    protected $table = 'text_slider';
    

    protected $fillable = [
        'content',
        'orderby',
        'status'
    ];

}
