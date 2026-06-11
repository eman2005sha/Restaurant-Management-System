<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Detail;
use App\Models\Delegate;
use App\Models\Notification;
class DeliverryController extends Controller
{
      public function __construct() {
     //$this->middleware('auth:api');
        $this->middleware('delivery');
    }
  public function makedone(){
     

    $delivery = Detail::all();
    foreach($delivery as $item){
        $item->status = 'done';
        $item->save();
    }
     return response()->json([
            'message' => 'delivery has delivered order successfully',]);
    }
    public function getOrdersDelivery(){



        $deliveres =Detail::get();
  return response()->json(['deliveres' => $deliveres]);
            
    }
    public function getMyNotification(Request $request,$id){
        
            $notification=Notification::find($id);
   
         return response()->json(['notification'=> $notification]); 
    }
    public function markAsRead($id){
           $notification=Notification::findOrFail($id);
          
           $notification->is_read =true;
           $notification->save();
              return response()->json(['message'=> 'تم تحديث حالة الاشعار ']);
    }
    }
  

