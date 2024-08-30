<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Smmproviders extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'token',
        'automatic_every',
        'automatic_price_update',
        'automatic_status_update',
        'status',
        'last_sync'
    ];
    public function products()
    {

        return $this->hasMany('App\Models\Products','selected_api', 'name');

    }
}
 