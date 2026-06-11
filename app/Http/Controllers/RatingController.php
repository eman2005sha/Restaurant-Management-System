<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;


class RatingController extends Controller
{
       public function rateRestaurant(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:255',
        ]);

        $rating = Rating::updateOrCreate(
            ['user_id' => auth()->id()],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );

        return response()->json([
            'success' => true,
            'message' => 'شكراً! تم تسجيل تقييمك بنجاح 🎉',
            'data' => $rating
        ]);
    }
}
