<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    use HasFactory;
    protected $fillable = [

        'user_id',
        'payment_id',
        'tracking',
        'currency',
        'amount', 
        'taxes', 
        'total', 
        'image',
        'notes',
        'status',
        'reason',
 
    ];
    public function getImageUrlAttribute(){
        if (file_exists(public_path('factures/'.$this->image)) && !empty($this->image)) {
            return asset('factures/'.$this->image);
        }else{
            return default_image();
        }
    }
    public function payment()
    {

        return $this->belongsTo('App\Models\PaymentMethods', 'payment_id', 'id')->withDefault();

    }
    public function user()
    {

        return $this->belongsTo('App\Models\User', 'user_id', 'id')->withDefault();

    }

    
    public function currencies()
    {

        return $this->belongsTo('App\Models\Currency', 'currency', 'id')->withDefault();

    }

}
