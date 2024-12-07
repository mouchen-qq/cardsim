<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'status',
      	'type',
        'processed_at',
      	'provider'
    ];

    public function order()
    {
        return $this->belongsTo(Orders::class)->withDefault();
    }
}
