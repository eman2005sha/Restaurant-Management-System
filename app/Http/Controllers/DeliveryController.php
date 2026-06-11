<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Detail;

class DeliveryController extends Controller
{
     public function setDeliveryType(Request $request, $userId){
       $userId = $request->user()->id;

    $request->validate([
        'delivery_type' => 'required|in:pickup,delivery'
    ]);
     $delivery =Detail::all();
    foreach($delivery as $item){
        $item->status = $request->delivery_type === 'delivery' ? 'assigned' : 'waiting_pickup';
        $item->save();
    }

   // $order =Detail::findOrFail($orderId);

   // if ($delivery->status !== 'جاهز') {
      //  return response()->json(['message' => 'الطلب غير جاهز حالياً.'], 400);
   // }

   // $order->delivery_type = $request->delivery_type;
  //  $order->status = $request->delivery_type === 'delivery' ? 'assigned' : 'waiting_pickup';
  //  $order->save();

    return response()->json(['message' => 'تم تحديد نوع الاستلام.']);
}


}
