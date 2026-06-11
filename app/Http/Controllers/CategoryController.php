<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    
public function updateImage(Request $request,$id){


     $request->validate([
        'image' => 'image|mimes:jpeg,png,jpg|max:2048',
    
    ]);
    $cat=Category::findOrFail($id);
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('category_picture', 'public');
        $cat->image = $path;
        $cat->save();
    }

    return response()->json(['message' => 'تم رغع الصورة بنجاح']);
}


     public function index()
    {
        $categories = Category::with('meals')->get()->map(function ($category) {
            $categoryArray = $category->toArray();
            array_pop($categoryArray);
            array_pop($categoryArray);
            array_pop($categoryArray);
            return $categoryArray;
        });

        return ['categories' => $categories];
    }
}
