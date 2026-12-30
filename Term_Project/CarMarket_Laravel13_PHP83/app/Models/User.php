<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','phone','password','role','is_active'];
    protected $hidden = ['password','remember_token'];
    protected function casts():array {return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean'];}
    public function cars():HasMany {return $this->hasMany(Car::class);}
    public function bookings():HasMany {return $this->hasMany(Booking::class);}
    public function purchaseRequests():HasMany {return $this->hasMany(PurchaseRequest::class);}
    public function reviews():HasMany {return $this->hasMany(Review::class);}
    public function favorites():BelongsToMany {return $this->belongsToMany(Car::class,'favorites')->withTimestamps();}
    public function isAdvertiser():bool {return $this->role==='advertiser';}
    public function isAdmin():bool {return $this->role==='admin';}
}
