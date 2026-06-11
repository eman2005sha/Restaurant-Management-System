<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['quantity','user_id', 'meal_id','image'];
    public function meal(){
        return $this->belongsTo(Meal::class);
    }
    public function user(){
        return $this->belongTo(User::class);
    }
}
