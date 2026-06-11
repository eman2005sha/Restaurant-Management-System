<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Meal;
use App\Models\Cart;
use App\Models\Order;
class CartController extends Controller
{
public function addToCart(Request $request)
{
    $user = auth()->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $request->validate([
          'quantity' => 'required|integer|min:1',
        'user_id' => 'required|exists:users,id',
        'meal_id' => 'required|exists:meals,id',
      
    ]);

    $meal = Meal::find($request->meal_id);
    if (!$meal) {
        return response()->json(['message' => 'meal not found'], 404);
    }

    $requestedQuantity = $request->quantity;

  // $car =Meal::with(['user','meal']);


    $cart = Cart::updateOrCreate(
         [
            'quantity' => $requestedQuantity,
         ],
        
        [
            'meal_id' => $request->meal_id,
        
         
            'user_id' =>$user->id,
            'image' =>$meal->image,
        ],
       
       
    );

    return response()->json(['message' => 'meal added to cart']);
}
//show cart

 public function showCart(Request $request) {
        $userId = $request->user()->id;
      $meals = Cart::with('meal')
            ->get()
            ->map(function ($cartItem) {
               $mealDetails = $cartItem->meal; 
                return [
                 
                    'cart_id' => $cartItem->id,
                    'quantity' => $cartItem->quantity,
                    'meal' => $mealDetails, 
                    
                ];
            });
            
        return response()->json([

            'meals' => $meals
        ]);
    }
///confirm orders
    public function checkout(Request $request){
        $cartItems =Cart::where('user_id' ,$request->user_id)->with(['meal'])->get();
        foreach ($cartItems as $item) {
          
            $order = Order::create([
                'user_id' => $item->user_id ,
                'meal_id' => $item->meal_id,
                'quantity' => $item->quantity,
                 'image' => $item->image,
                'status' => 'confirmed',
            ]);

            
           // $product->decrement('amount', $item->amount);
        }

        
        Cart::where('user_id' ,$request->user_id)->delete();

        return response()->json(['message' => 'Order confirmed']);
    }
    //عرض الطلبيات
    public function showOrders($userId) {
        $orders=Order::where('user_id',$userId)->get()->map(function($order){
            $orderArray= $order->toArray();
            array_pop($orderArray);
            array_pop($orderArray);
            
            return  $orderArray;
    });
    return   $orders ;
        
    }
  }    




    
        
  








