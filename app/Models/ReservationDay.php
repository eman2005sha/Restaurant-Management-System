<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationDay extends Model
{
    use HasFactory;
      protected $fillable = [ 'name','phone_number','suitable_Reservation','reservation_date','number_of_people'];
}


