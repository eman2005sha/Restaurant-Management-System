<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
public function Reservate(Request $request){
$request->validate([
        'name' => 'required' ,
        'phone_number'=> 'required|string' ,
        'number_of_people' => 'required|integer' ,
        'reservation_data' => 'required|date',
        'reservation_hours'=> 'required|string' ,
        'table_number' =>'required|integer|max:50',
    ]);
     $tableExist=Reservation::where('table_number',$request->table_number)->exists();
    if($tableExist){
      return response()->json(['message' => 'تم حجز الطاولة مسبقا.']);  
    }
    else{
    Reservation::create($request->all());
    return response()->json(['message' => 'Reservation created successfully.']); 
}}



 public function showReservate() {
         $reservations =Reservation::get()->map(function ($reservation) {
            $reservateArray =$reservation->toArray();
            array_pop($reservateArray);
            array_pop($reservateArray);
            return   $reservateArray;
        });

        return ['reservations' =>$reservations];
    }
}
    
   

