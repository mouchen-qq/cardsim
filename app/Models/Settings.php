<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;

     /**

     * The attributes that are mass assignable.

     *

     * @var array

     */

     protected $fillable = [
        'key',
        'value'
    ];

    public function key($type)
    {
        return $this->where('key', $type)->first();
    }

    public function value($type)
    {
        return (isset($this->key($type)->value)) ? $this->key($type)->value : '';
    }

    public static function updateValue($key, $value)
    {
        $setting = self::where('key', $key)->first();

        if ($setting == null ) {

            $setting = new self();

            $setting->key = $key;

        }
        
        $setting->value = $value;
        
        $setting->save();

        return true;
    }
}
