<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\ReservationDay;
class ReservationDayController extends Controller
{
    public function Reservateday(Request $request){
$request->validate([
        'name' => 'required' ,
        'phone_number'=> 'required|string' ,
      'suitable_Reservation'=>'required|string' ,
        'reservation_date' => 'required|date',
       'number_of_people' => 'required|integer' ,
    ]);
    
    
     ReservationDay::create($request->all());
    return response()->json(['message' => 'Reservation created successfully.']); 
}



 public function showReservateday() {
         $reservations =ReservationDay::get()->map(function ($reservation) {
            $reservateArray =$reservation->toArray();
            array_pop($reservateArray);
            array_pop($reservateArray);
            return   $reservateArray;
        });

        return ['reservations' =>$reservations];
    }
}
    
   



