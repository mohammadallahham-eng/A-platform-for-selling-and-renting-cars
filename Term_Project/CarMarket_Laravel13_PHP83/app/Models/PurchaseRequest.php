<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PurchaseRequest extends Model {
 protected $fillable=['car_id','user_id','message','status'];
 public function car():BelongsTo{return $this->belongsTo(Car::class);}
 public function customer():BelongsTo{return $this->belongsTo(User::class,'user_id');}
}
