<?php

namespace App\Http\Controllers;
use App\Models\Meal;
use App\Models\Favorite;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class FavoriteController extends Controller
{
   public function addMealToFavorite($meal_id) {
    $meal = Meal::find($meal_id);
    if(!$meal){
            return resposnse()->json(['message' => 'meal not found'], 404);
    }
    $favorite = Favorite::where('user_id',auth()->id())->where('meal_id',$meal_id)->first();
    if($favorite){
 return response()->json(['message' => 'this meal is already in your favorite']);
    }
    Favorite::create([
        'user_id'=>auth()->id(),
        'meal_id'=>$meal_id,
    ]);
     return response()->json(['message' => 'meal added to favorite successfully']);
   

    }
   public function  MyFavoriteMeal(){
    $fav_id =Favorite::where('user_id',auth()->user()->id)->get('meal_id');
$fav=Meal::whereIn('id', $fav_id )->get(['id','name','category_id','image']);
 return response()->json([
            "message"=>"favorites",
            "data"=>$fav
            
        ]);
   }
     public function remove_meal_from_favourites($id){
        $fav=Favorite::where(['user_id'=>auth()->user()->id,'meal_id'=>$id])->first();
        if(isset($fav)){
            $fav->delete();
             return response()->json([
            "message"=>"its been deleted successfully",
            
          ]);
        }
     }


}
