<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethods extends Model
{
    use HasFactory;
    /*

     * Table Name Specified

     */

     protected $table = 'payment_methods';

    protected $fillable = [

        'name',
        'description', 
        'image', 
        'comission', 
        'value', 
        'status',

    ];

    public function getImageUrlAttribute(){
        if (file_exists(public_path('factures/'.$this->image)) && !empty($this->image)) {
            return asset('factures/'.$this->image);
        }else{
            return default_image();
        }
    }
    

}   

