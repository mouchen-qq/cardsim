<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;

    /*

     * Table Name Specified

     */

     protected $table = 'categories';

     /**

     * The attributes that are mass assignable.

     *

     * @var array

    */

    protected $fillable = [
        'name',
        'slug',
        'image', 
        'status', 
        'sortby'
    ];

    public function getImageUrlAttribute(){
        
        return asset('uploads/'.$this->image);
        
    }
    
    public function company(){
        return $this->hasMany('App\Models\Company','category_id', 'id');
    }
}
