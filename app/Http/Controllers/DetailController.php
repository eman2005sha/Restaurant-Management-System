<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Detail;
use App\Models\Reservation;
use App\Models\Order;


class DetailController extends Controller
{
      public function  showOrderDetailes(Request $request){
$order =Order::with(['user','meal'])->findOrFail($request->order_id);
$quantity=$order->quantity;

 $totalprice=$quantity * $order->meal->price;
    $user =$order->user; 
    $table = Reservation::where('id',$user->id)->latest()->first();
//$mel=Meal::whereIn('id', $orderId)->get(['name','price','component','category_id']);
//$mel =$order->meal;

  Detail::create([
    'order_id' =>$request->order_id, 
    'customer_name'=>$order->user->name,
     'table_number' =>$table->table_number,
     'name' =>$order->meal->name,
     'price_total' => $totalprice,
     'component'=>$order->meal->component,
     'status' => 'waiting',
    ]);
    
    return response()->json([
            "message"=>"Order Detailes",
                "order_id" =>$request->order_id,
            "customer_name"=>$order->user->name,
             "table_number" =>$table->table_number,
     "name" =>$order->meal->name,
     "price_total" => $totalprice,
     "component"=>$order->meal->component,
       'status' => 'waiting',
        ]);
    
   }
}


