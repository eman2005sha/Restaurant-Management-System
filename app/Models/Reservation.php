<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
      protected $fillable = [ 'name','phone_number','number_of_people','reservation_data','reservation_hours','table_number'];
}
