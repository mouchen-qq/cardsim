<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blackuser extends Model
{
    use HasFactory;
    
    public $table = "black_user";

    protected $fillable=['user_id','user_note'];   
   
    
    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id')->withDefault();
    }

    
}
