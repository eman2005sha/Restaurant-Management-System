<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Models\Meal;
use App\Models\Detail;
use App\Models\Order;
use Illuminate\Http\Request;
use illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
 public function payForOrder(Request $request, $orderId)
{
    
         $user = auth()->user();
    $order = Order::with('details')->where('user_id', $user->id)->findOrFail($orderId);

    $total = 0;
    foreach ($order->details as $detail) {
       //  $total += $detail->meal->price * $detail->quantity;
        $total = $detail->price_total;
    }

    $wallet = $user->wallet;

    if (!$wallet || $wallet->balance < $total) {
        return response()->json(['message' => 'الرصيد غير كافٍ'], 422);
    }

    $wallet->balance -= $total;
    $wallet->save();

    WalletTransaction::create([
        'user_id' => $user->id,
        'amount' => $total,
        'type' => 'payment',
        'note' => 'دفع طلب #' . $order->id,
    ]);

    $order->status = 'paid';
    $order->save();

    return response()->json(['message' => 'تم دفع الطلب بنجاح']);
}

  
}
   