<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Car extends Model
{
    protected $fillable=['user_id','title','brand','model','year','condition','listing_type','price','currency','mileage','city','description','transmission','fuel','status','moderation_note','approved_at'];
    protected function casts():array {return ['approved_at'=>'datetime','year'=>'integer','mileage'=>'integer','price'=>'decimal:3'];}
    public function owner():BelongsTo {return $this->belongsTo(User::class,'user_id');}
    public function images():HasMany {return $this->hasMany(CarImage::class)->orderBy('position')->orderBy('id');}
    public function bookings():HasMany {return $this->hasMany(Booking::class);}
    public function purchaseRequests():HasMany {return $this->hasMany(PurchaseRequest::class);}
    public function reviews():HasMany {return $this->hasMany(Review::class);}
    public function fans():BelongsToMany {return $this->belongsToMany(User::class,'favorites')->withTimestamps();}
    public function getCoverUrlAttribute():string {return $this->images->first() ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->images->first()->path) : asset('images/car-placeholder.svg');}
}
