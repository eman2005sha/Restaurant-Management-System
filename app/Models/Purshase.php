<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purshase extends Model
{

    use HasFactory;
    protected $fillable=['user_id','meal_id','quantity' ,'status'];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function product(){
        return $this->belongsTo(Meal::class);
    }
}
