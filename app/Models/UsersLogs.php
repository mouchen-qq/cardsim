<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersLogs extends Model
{
    use HasFactory;
    public $table = "users_logs";
  
    protected $fillable = [
        'user_id',
        'amount',
        'prev_balance',
        'new_balance',
        'action_id',
        'action',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');

    }
  

}
