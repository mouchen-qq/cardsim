<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
    protected $appends = ['image_url'];
    /*

     * Table Name Specified

     */

    protected $table = 'slider';
    

    protected $fillable = [
        'name',
        'image',
        'orderby',
        'status'
    ];

    public function getImageUrlAttribute(){
        
        return asset('uploads/'.$this->image);
        
    }
    

}
