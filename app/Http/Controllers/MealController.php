<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal;
use Illuminate\Support\Facades\Auth;

class MealController extends Controller
{

    public function updateImage(Request $request,$id){


     $request->validate([
        'image' => 'image|mimes:jpeg,png,jpg|max:2048',
    
    ]);
    $cat=Meal::findOrFail($id);
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('meal_picture', 'public');
        $cat->image = $path;
        $cat->save();
    }

    return response()->json(['message' => 'تم رغع الصورة بنجاح']);
}
     public function showmeal($id){
     $product=Meal::find($id);
        $mealArray= $meal->toArray();
      array_pop($mealArray);
      array_pop($mealArray);
      return response()->json($mealArray);
   }
    public function index($categoryId)
    {
        $meals = Meal::where('category_id', $categoryId)
            ->get()
            ->map(function ($meal) {
                $mealArray = $meal->toArray();
                array_pop($mealArray);
                array_pop($mealArray);
                return   $mealArray;
            });

        return ['meals' => $meals ];
    }
}
