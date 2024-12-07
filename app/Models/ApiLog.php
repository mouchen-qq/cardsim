<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    use HasFactory;
    
    protected $table = 'api_logs';
    
    protected $fillable = [
        'order_id',
        'external_service',
        'endpoint',
        'http_method',
        'request_payload',
        'response_payload',
        'error_message',
    ];
}
