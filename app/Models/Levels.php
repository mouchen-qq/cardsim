<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Levels extends Model
{
    use HasFactory;

    protected $fillable=[
        'name',
        'target',
        'low_target',
        'ratio',
        'text',
        'image'
    ];   


    public function getImageUrlAttribute(){
        
        return asset('uploads/'.$this->image);
        
    }
    
}
