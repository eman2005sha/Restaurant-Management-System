<?php

namespace App\Http\Controllers\Api;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function __costruct(){
        $this->middleware('auth:api', ['except' => ['login' ,'register']]);

    }
 

   

public  function login(Request $request){
    $validtore =$request->validate([
        "email" => "required|email" ,
        "password" => "required|string" ,

    ]);
    $user=User::where('email',$validtore['email'])->first();
    if(!$user ||!Hash::check($validtore['password'],$user->password)) {
        return response()->json(['error'=> _('the email or password is woring')]);

    }
else{
    $role =$user->role;
    $token =$user->createToken('Auth_token')->plainTextToken;
    return response()->json([
       
        "Token"=>$token,
        "role"=>$role
    ]);
}}

    public function register(Request $request){
        $validator =Validator::make($request->all(),[
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email', 
            'password' => 'required|string',
             'role' => 'integer'
        ]);
        if($validator->fails()){
            return response()->json($validator->errors()->toJson() , 400);
        } 
        $user =User::create(array_merge(
            $validator->validated(),
           ['password' => bcrypt($request->password )] 
        ));
       $role=$user->role;
        $token =$user->createToken('Auth_token')->plainTextToken;
        $user['token']=$token;
        return response()->json([
            "Token"=>$token,
            "role"=>$role
            
        ]);
    }
/////logout
   
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
    
        return response()->json(['message' => 'logged out']);
    }
 //////////profile
 public function update(Request $request){
    $user = Auth::user();
    $request->validate([
        'first_name' => 'nullable|string|max:255',
        'last_name' => 'nullable|string|max:255',
        'profile_picture' => 'image|mimes:jpeg,png,jpg|max:2048',
        'location' => 'nullable|string|max:255',
    ]);
    $user=auth()->user();

    if ($request->hasFile('profile_picture')) {
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        $user->profile_picture = $path;
    }

   $user->update($request->only(['first_name', 'last_name', 'location']));
   $user->save();
    return response()->json(['message' => 'تم تحديث البيانات بنجاح', 'user' => $user]);
}


public function updateTheme(Request $request)
{
    $request->validate([
        'theme' => 'required|in:light,dark',
    ]);

    $user = auth()->user();
    $user->theme = $request->theme;
    $user->save();

    return response()->json([
        'message' => 'تم تحديث الوضع بنجاح',
        'current_theme' => $user->theme,
    ]);
}

















}

   
    



