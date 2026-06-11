<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Meal;
use App\Models\Order;
use App\Models\Purshase;

class purshaseController extends Controller
{
    public function shows($userId){
       // /$user= Auth::user()->user_id;
        $orders=Purshase::where('user_id',$userId)->get()->map(function($order){
            $orderArray= $order->toArray();
            array_pop($orderArray);
            array_pop($orderArray);
            
            return  $orderArray;
    });
    return   $orders ;
        
    }
}
