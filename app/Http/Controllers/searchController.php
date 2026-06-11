<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
    use App\Models\meal;
    use App\Models\category;



class SearchController extends Controller
{
    public function search(Request $request){
        $query=$request->input('query');
        $meals=Meal::where('name','LIKE',"%{$query}%")
        ->orWhere('component','LIKE',"%{$query}%")->get();
//$stores=Store::where('name','LIKE',"%{$query}%")
       // ->orWhere('location','LIKE',"%{$query}%")->get();
                                                     //  ->orWhere('location','LIKE',"%{$query}%")->get();
        return response()->json([
        'meals'=>$meals,]);
        
        }
        public function shows($id){
            $meal=Meal::find($id);
            if(!$meal){
                return response()->json(['message:'=>'meal not found'],404);
            }
            return response()->json([$meal]);
        }
}
