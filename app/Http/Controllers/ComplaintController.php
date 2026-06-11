<?php

namespace App\Http\Controllers;
use App\Models\Complaint;

use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string|max:500',
        ]);

        // إنشاء تعليق جديد
        $complaint = Complaint::create([
            'user_id' => $request->user_id,
            'message' => $request->message,
        ]);

        return response()->json([
            'message' => 'تم إرسال الشكوى بنجاح!',]);
    }

      /////////
   


}
