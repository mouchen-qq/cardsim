<?php

namespace App\Models;

use App\Traits\CompanyTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory , CompanyTrait;

    /*

     * Table Name Specified

     */

     protected $table = 'companies';

     /**

     * The attributes that are mass assignable.

     *

     * @var array

     */

    protected $fillable = [
        'name', 
        'category_id',
        'image', 
        'type', 
        'enable_qty', 
        'enable_field',  
        'custom_field', 
        'minimum', 
        'maximum', 
        'status', 
        'visibility',
        'sortby',
        'cities_visibility',
        'selected_cities',
        'check_player_enable',
        'check_player_api',
        'check_player_type',
        'check_player_required'
    ];

    protected $casts = [      
        'visibility' => 'array',
        'selected_cities' => 'array'
    ];
    public function getImageUrlAttribute(){
        
        if (file_exists(public_path('uploads/'.$this->image)) && !empty($this->image)) {
            return asset('uploads/'.$this->image);
        }else{
            return default_image();
        }
    }
   
    public function products()
    {

        return $this->hasMany('App\Models\Products','company_id', 'id');

    }

    public function category()
    {

        return $this->belongsTo(Categories::class,'category_id');

    }



}
