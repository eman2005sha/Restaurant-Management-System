<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Meal;
use App\Models\Offer;
class OfferController extends Controller
{
    
     public function __construct() {
     //$this->middleware('auth:api');
        $this->middleware('admin');
    }
  public function addOfferToMeal(Request $request , $mealId) {

 $validated =$request->validate([
    'name' => 'required|string',
    'discount_percentage'=> 'required|string',
    'start_date' => 'required|date',
        'end_date' => 'required|date',

   ]); 
     $meall=Meal::findOrFail($mealId);
      $offer = Offer::create([
           'meal_id' => $mealId,
           'name' =>  $validated['name'],
           'is_on_offer'=> true,
          'discount_percentage' =>  $validated['discount_percentage'],
          'start_date' =>  $validated['start_date'],
          'end_date' =>  $validated['end_date'],
        ]);
   
 return response()->json([
        ' message' => ' تم تطبيق العرض على الوجبة ',
        'offer'=>   $offer,
    ]);

  } 
}

