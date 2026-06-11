<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;
     protected $fillable = [ 'meal_id','name','is_on_offer','discount_percentage','start_date','end_date'];
       public function meal(){
        return $this->belongsTo(Meal::class);
    }
}
