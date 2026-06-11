<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\searchController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\RestaurantSettingsController;
use App\Http\Controllers\ReservationDayController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminnController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\DeliverryController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

///2|KKFZTPJ86cOp5FASJ2ys8KJtNOwsFKjg5GKeGcdQ7b0538e2
                /*1.2.3 تسجيل دخول وخروج والمعلومات الشخصية*/  
    Route::post('/login',[AuthController::class,'login']);
    Route::post('/register',[AuthController::class,'register']);
    
    Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');
    Route::middleware('auth:sanctum')->post('/user/update',[AuthController::class,'update']);


                             /*عرض الاصناف والوجبات*/
    Route:: middleware('auth:sanctum')->group(function(){
 
    Route::get('/showmeal/{categoryId}',[MealController::class,'index']);
    Route::get('/showCategory',[CategoryController::class,'index']);
                         /*رفع الصورللاصناف والوجبات*/
     Route::post('/updateImage/{id}',[CategoryController::class,'updateImage']);
 Route::post('/updateImagemeal/{id}',[MealController::class,'updateImage']);


                       /*4الاضافة الى السلة وعرض السلة*/  
    Route::post('/addToCart',[CartController::class,'addToCart']);
    Route::get('/showCart' ,[CartController::class,'showCart']);

                    /*5تأكيد الطلب وعرض الطلبات*/ 
    Route::post('cart/checkout',[CartController::class,'checkout']);
    Route::get('/showOrders/{userId}' ,[CartController::class,'showOrders']);

                       /*امكانية حذف الطلب */
   // Route::post('/orders/{id}',[OrderController::class,'update']);
    Route::delete('/orders/{id}',[OrderController::class,'destroy']);

           /*6.7البحث عن وجبة معينة واختيار وجبة معينه لرؤية تفاصيلها*/
    Route::get('/search' ,[SearchController::class,'search']);
    Route::get('/meal/{id}',[SearchController::class,'shows']);

                             
    /*حجز في المطعم وعرض الحجز*/
    Route::post('/reservation',[ReservationController::class,'Reservate']);
    Route::get('/showReservate' ,[ReservationController::class,'showReservate']);

                          /*حجز في المطعم ليوم كامل وعرض الحجز*/
    Route::post('/reservationday',[ReservationDayController::class,'Reservateday']);
    Route::get('/showReservateday' ,[ReservationDayController::class,'showReservateday']);



                       /*والاضافة الى المفضلة وعرض المفضلة وامكانية الحذف منها*/
    Route::post('/addMealToFavorite/{meal_id}',[FavoriteController::class,'addMealToFavorite']);
    Route::get('/myfavoriteMeal' ,[FavoriteController::class,'MyFavoriteMeal']);
    Route::delete('/remove_meal_from_favorite/{favorites_id}',[FavoriteController::class,'remove_meal_from_favourites']);


                                 /*معلومات الاتصال*/
    Route::get('/settings', [RestaurantSettingsController::class, 'getSettings']);

                               /*عرض تفاصيل الطلب*/
    Route::post('/showOrderDetailes',[DetailController::class,'showOrderDetailes']);
                              //اضافة شكوى
    Route::post('/comments',[ComplaintController::class,'store']);
    ////          وضع ليلي/نهاري               
    Route::post('/user/theme',[AuthController::class,'updateTheme']);
                        /*دغع إلكتروني */
    Route::post('/orders/{orderId}/pay',[WalletController::class,'payForOrder']); 
                              /*نوع التوصيل */
    Route::post('/order/{userId}/delivery-type',[DeliveryController::class,'setDeliveryType']);
                           /* إضافة تقييم وتعليق*/
    Route::post('/rate', [RatingController::class, 'rateRestaurant']);
                                   /*  طلبات الأدمن*/
    Route::post('admin/settings/update', [AdminnController::class, 'updateSettings']);//تعديل اوقات العمل
    Route::get('admin/comments', [AdminnController::class, 'index']); // للحصول على جميع الشكاوي
    Route::delete('admin/comments/{id}', [AdminnController::class, 'destroy']); // لحذف شكوى
    Route::post('admin/resetpassword/{userId}',[AdminnController::class,'ResetPassword']);//اعادة تعيين كلمة المرور
    Route::post('admin/addcategory',[AdminnController::class, 'addCategory']); //اضافة صنف
    Route::post('admin/addmeal/{categoryId}',[AdminnController::class, 'addMeal']);// اضافة وجبة معينة 
    Route::delete('admin/category/{id}',[AdminnController::class,'deleteCategory']);//حذف صنف
    Route::delete('admin/meal/{id}',[AdminnController::class,'deleteMeal']);// حذف وجبة 
    Route::get('admin/showOrders' ,[AdminnController::class,'viewOrders']);//عرض جميع طلبات الزبائن
    Route::post('admin/orders/{id}/update-status' ,[AdminnController::class,'updateStatus']);//تحيث حالة الطلب
    Route::post('admin/addoffer/{mealId}',[OfferController::class, 'addOfferToMeal']);//تقديم عروضات وحسومات
    Route::post('admin/wallet/charge/{user}',[AdminnController::class,'chargeWallet']);//شحن محفظة الزبون 
    Route::post('/admin/orders/{userId}/assign-delegate', [AdminnController::class, 'assignDelegate']);////تعيين مندوب وارسال اشعار للدلفري 
    Route::post('admin/delegate',[AdminnController::class, 'addDelegate']);// إضافة مندوب 
    Route::delete('admin/delegate/{id}',[AdminnController::class, 'deleteDelegate']);// حذف مندوب 
    Route::get('admin/rating',[AdminnController::class, 'indexs']);// عرض التعليقات والتقييات 
    
                                    /*  طلبات الدلفري*/
    Route::get('delivery/orderdelivered',[DeliverryController::class, 'makedone']);  //توصيل الطلب                    
    Route::get('delivery/getordersdelivered',[DeliverryController::class, 'getOrdersDelivery']);// عرض طلبات التوصيل
    Route::get('delivery/getnotification/{id}',[DeliverryController::class, 'getMyNotification']);//عرض الاشعارات الخاصة بالدلفري                             
    Route::patch('delivery/read/{id}',[DeliverryController::class, 'markAsRead']); // تحديث حالة الاشعار
});
