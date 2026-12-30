<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Booking extends Model {
 protected $fillable=['car_id','user_id','start_date','end_date','daily_rate','total_price','status','note'];
 protected function casts():array{return ['start_date'=>'date:Y-m-d','end_date'=>'date:Y-m-d','daily_rate'=>'decimal:3','total_price'=>'decimal:3'];}
 public function car():BelongsTo{return $this->belongsTo(Car::class);}
 public function customer():BelongsTo{return $this->belongsTo(User::class,'user_id');}
}
