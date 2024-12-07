<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiProvider extends Model
{
    use HasFactory;

    
    protected $table = 'apis_providers';

    protected $fillable = [
        'name',
        'url',
        'token',
        'type',
        'status',
        'sync_price_status',
        'log_status'
    ];
    
}
 