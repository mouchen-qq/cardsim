<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'distributor',
        'balance',
        'dist_profit',
        'email_auth',
        'enable_list',
        'lastSeen',
        'role_as',
        'adress',
        'city',
        'notes',
        'commission',
        'level_id',
        'level_score',
        'status',
        'permission',
        'image',
        'earningSystem',
        'earning_admin_value',
        'earning_dist_value',
        'currency',
        'enable_api',
        'api_key',
        'player_search_visibility',
        'selected_bots',
        'remember_token',
        'googlefactor',
        'google2fa_secret',
        'enable_biometric',
        'webauthn_id',
        'enable_negative',
        'negative_value',
        'device_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'lastSeen' => 'datetime',
        'selected_bots' => 'array',
    ];
    
    public function orders()
    {

        return $this->hasMany('App\Models\Orders','user_id', 'id');

    }
    public function charge()
    {

        return $this->hasMany('App\Models\ChargeBalance','user_id', 'id');

    }
    public function deposit()
    {

        return $this->hasMany('App\Models\Transactions','user_id', 'id');

    }
    public function vouchers()
    {

        return $this->hasMany('App\Models\Vouchers','user_id', 'id');

    }
    public function userlogs()
    {

        return $this->hasMany('App\Models\UsersLogs','user_id', 'id');

    }
    public function dist()
    {
        return $this->belongsTo(self::class, 'distributor', 'id');
    }
    function dists(){
        return $this->hasMany(self::class, 'distributor');
    }
    public function unverify() 
    {
        $this->email_verified_at = null;

        $this->save();
    }
    public function socialiteLogin(): BelongsTo
    {
        return $this->belongsTo(SocialiteLogin::class);
    }
    public function buying_voucher()
    {

        return $this->hasMany('App\Models\Vouchers','buyer_id', 'id');

    } 
    public function withdrawals()
    {
        return $this->hasMany('App\Models\Withdrawals','user_id', 'id');

    } 
    public function permissions()
    {
        return $this->belongsTo('App\Models\Permissions','permission', 'id');

    } 
    public function becurrency()
    {
        return $this->belongsTo('App\Models\Currency','currency', 'id')->withDefault();

    } 
    public function hasAccess($access)
    {
      return !is_null($access) &&  !is_null($this->permissions) && !is_null($this->permissions->access) && in_array($access, $this->permissions->access);
    }
    public function level()
    {
        return $this->belongsTo(Levels::class, 'level_id', 'id')->withDefault();
    }
    public function upgradeLevel()
    {   
        $sum = $this->level_score;
        $alllevel = Levels::all();
        $nextlevel = Levels::where('id','>',$this->level_id)->first();
        $currentlevel = Levels::where('id',$this->level_id)->first();
        
        if ($nextlevel) {
            if ($sum >= $currentlevel->target) {
                if($sum <= $nextlevel->target) { //check if the user trying level up more than one level
                         $this->update([
                          'level_id'=> $nextlevel->id,
                          'level_score' => $sum - $currentlevel->target
                      ]); 
                }elseif ($sum >= $nextlevel->target) {
                      //calculate all levels
                      $newsome = 0;//5600 >= 2000
                      foreach ($alllevel as $level) {
                          if ($level->id >= $currentlevel->id){//4 >= 1,2,3,-->4,5,6 levels
                              $newsome += $level->target; 
                              if ($sum <= $newsome) {
                                  $newsome = $newsome - $level->target; //remove this level score
                                  $finalscore = $sum - $newsome;
                                  $this->update([
                                      'level_id'=> $level->id,
                                      'level_score' => $finalscore
                                  ]);
                                  break;
                              }
                          }
                      }
      
      
                }
            }
        }
        
    }

    public function getImageUrlAttribute(){
        
        if($this->image)
        {
            return asset('profiles/'.$this->image);
        }
        return asset('assets/images/blank_profile_male.jpg');
    }
  
}
