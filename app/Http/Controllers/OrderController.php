<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{      
     public function index()
        {
            $orders = Auth::user()->orders()->get();
            return response()->json($orders);
        }
   //////////////////
   /*
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        if ($order->status != 'confirmed') {
            return response()->json(['message' => 'Cannot update this order'], 400);
        }

        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $meal = $order->meal;
    
        $avialableStock = $meal->quantity;
        $currentOrderQuantity = $order->quantity;
        $newQuantity = $data['quantity'];

        if ($avialableStock + $currentOrderQuantity < $newQuantity) {
            return response()->json(['message' => 'Not enough stock',
            'availableStock' => $avialableStock + $currentOrderQuantity,
            'requestedQuantity' => $newQuantity,
            'mealQuantity' => $avialableStock,
            'currentOrderQuantit' => $currentOrderQuantity
        ],400);
        }
$meal->quantity += $currentOrderQuantity;
$meal->quantity -= $newQuantity;
      
        $order->update(['quantity' => $newQuantity]);

        return response()->json($order);
        }*/

    //دالة الغاء
        public function destroy($id)
        {
            $order = Order::findOrFail($id);
            if ($order->status != 'confirmed') {
                return response()->json(['message' => 'Cannot cancel this order'], 400);
            }

            $order->delete();
            
            return response()->json(['message' => 'Order cancelled']);
        }
}
