<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable=['user_id','meal_id','quantity' ,'image','status'];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function meal(){
        return $this->belongsTo(Meal::class);
    }
    public function details(){
        return $this->hasMany(Detail::class);
    }
    /*public function deliveries(){
        return $this->hasMany( Delivery::class);
    }*/
}
