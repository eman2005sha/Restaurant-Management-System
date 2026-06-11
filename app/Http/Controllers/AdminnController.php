<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Models\Meal;
use App\Models\RestaurantSetting;
use App\Models\Complaint;
use App\Models\Category;
use App\Models\Order;
use App\Models\Detail;
 use App\Models\Notification;
use App\Models\Delegate;
use App\Models\Rating;
use Illuminate\Http\Request;
use illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminnController extends Controller
{

     public function __construct() {
     //$this->middleware('auth:api');
        $this->middleware('admin');
    }
     public  function ResetPassword( $userId){
   $user=User::find($userId);
  if(!$user){
     return response()->json(["مستخدم غير موجود"]);
  }
   $user->password =Hash::make('123456');
     $user->save();
     return response()->json(["تم اعادة تعيين كلمة المرور الى الافتراضي 123456"]);
    }

    public function updateSettings(Request $request)
        {
            $settings = RestaurantSetting::first();
            $settings->update($request->all());
            return response()->json(['message' => 'تم تحديث المعلومات بنجاح!']);
        }
         public function index()
    {
        // استرجاع جميع الشكاوى
        $complaints = Complaint::all();

        return response()->json($complaints);
    } 
    
    public function destroy($id)
{
    $complaint = Complaint::findOrFail($id);
    $complaint->delete();
    return response()->json([
        'message' => 'تم حذف الشكوى بنجاح!',]);
    return response()->json(null, 204);
}
public function addCategory(Request $request){
   $validated =$request->validate([
    'name' => 'required|string',
    'image'=> 'required|image|mimes:jpeg,png,jpg|max:2048',
   ]); 
   
    if ($request->hasFile('image')) {
        $image = $request->file('image')->store('category_picture', 'public');
             
    }
    $category = Category::create([
        'name' =>  $validated['name'],
        'image' => $image,
    ]);
    return response()->json([
        ' message' => 'تم اضافة الصنف بنجاح',
        'category'=>  $category
    ]);
}

public function addMeal(Request $request ,$categoryId){
   $validated =$request->validate([
    'name' => 'required|string',
    'price'=> 'required|numeric|min:0',
    'component' => 'required|string',
    'image'=> 'required|image|mimes:jpeg,png,jpg|max:2048',
   ]); 
   
    if ($request->hasFile('image')) {
        $image = $request->file('image')->store('meal_picture', 'public');
             
    }
    $meal = Meal::create([
        'name' =>  $validated['name'],
        'price' =>  $validated['price'],
        'component' =>  $validated['component'],
         'category_id' =>  $categoryId,
        'image' => $image,
    ]);
    return response()->json([
        ' message' => 'تم اضافة الوجبة بنجاح',
        'meal'=>  $meal
    ]);
}
public function deleteCategory($id){
    $cate =Category::findOrFail($id);
      $cate->delete();
      return response()->json(['message' => 'category deleted']);
   
}
public function deleteMeal($id){
    $cate =Meal::findOrFail($id);
      $cate->delete();
      return response()->json(['message' => 'meal deleted']);
   
}
public function viewOrders() {
        $orders=Order::get()->map(function($order){
            $orderArray= $order->toArray();
            array_pop($orderArray);
            array_pop($orderArray);
            
            return  $orderArray;
    });
    return   $orders ;
        
    }
 

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:waiting,مرفوض,قيد الإعداد,مقبول,جاهز',
        ]);
    
      $detail  = Detail::findOrFail($id);
    
        //$detail = $order->detailOrder; // بفضل استخدام العلاقة بدل query
    
        if (!$detail) {
            return response()->json(['message' => 'تفاصيل الطلب غير موجودة'], 404);
        }
    
        
            if ($request->status === 'مرفوض') {
                $detail->status = 'مرفوض';
            } elseif ($request->status === 'مقبول') {
                $detail->status = 'قيد الإعداد';
            }
         elseif ($detail->status === 'قيد الإعداد' && $request->status === 'جاهز') {
            $detail->status = 'جاهز';
        }
    
        $detail->save();
    
        return response()->json(['message'=>'تم تحديث حالة تفاصيل الطلب بنجاح','current_status'=>$detail->status]);
}

public function chargeWallet(Request $request, $userId)
{

    // التحقق من القيمة المطلوبة
    $request->validate([
        'amount' => 'required|numeric|min:1',
    ]);

    $user = User::findOrFail($userId);
    if(!$user->wallet){
        $user->wallet()->create([
            'user_id'=>$user->id,
            'balance'=>$request->amount,
        ]);
    }else{
     $wallet = $user->wallet;
    $wallet->balance += $request->amount;
    $wallet->save();
    }


    WalletTransaction::create([
        'user_id' => $user->id,
        'amount' => $request->amount,
        'type' => 'charge',
        'note' => 'شحن من قبل الأدمن',
    ]);

    return response()->json(['message' => 'تم شحن المحفظة بنجاح.']);
}
// تعيين مندوب 
public function assignDelegate(Request $request,$userId)
{
      $userId = $request->user()->id;
   
     $delivery =Detail::latest()->first();

    if ($delivery->status !== 'assigned' ) {
       return response()->json(['message' => 'لا يمكن تعيين مندوب لهذا الطلب.'], 400);
    }

    $delegate = Delegate::where('is_available', true)->first();

    if (!$delegate) {
        return response()->json(['message' => 'لا يوجد مندوب متاح.'], 400);
    }

  // $order->delegate_id = $delegate->id;
 
     $delivery =Detail::all();
    foreach($delivery as $item){
       
        $item->status = 'قيد التوصيل';
        $item->save();
    }

    $delegate->is_available = false;
    $delegate->save();
  //  $delegateId=Delegate::get(['id']);
 $userIdd =$request->user_idd;
    Notification::create([
        'user_id'=>$userIdd ,
        'delegate_id'=>$delegate->id,
        'message'=>" تم تعينك لتوصيل الطلبات ", 
     
    ]);

    return response()->json(['message' => 'تم تعيين المندوب.']);
}

public function markDelivered($orderId) //انهاء التوصيل
{
    
    $delivery =Detail::all();

    if ($delivery->status !== 'قيد التوصيل') {
        return response()->json(['message' => 'الطلب غير قيد التوصيل.']);
    }

    foreach($delivery as $item){
       
        $item->status = 'قيد التوصيل';
        $item->save();
    }
    if ($delivery->delegate) {
        $delivery->delegate->is_available = true;
        $delivery->delegate->save();
    }

    return response()->json(['message' => 'تم توصيل الطلب.']);
}


//////////اضافة مندوب

public function addDelegate(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'phone' => 'nullable|string|max:20',
    ]);

    $delegate = Delegate::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'is_available' => true,
    ]);

    return response()->json(['message' => 'تمت إضافة المندوب بنجاح', 'delegate' => $delegate]);
}


///حذف مندوب
public function deleteDelegate($id)
{
    $delegate = Delegate::findOrFail($id);

    $delegate->delete();

    return response()->json(['message' => 'تم فصل المندوب (حذفه) بنجاح']);
}

public function indexs(){
$ratings= Rating::with('user')->latest()->get();
return response()->json(['success'=>true,'data'=>$ratings]);
    
}
} 

   
    

    