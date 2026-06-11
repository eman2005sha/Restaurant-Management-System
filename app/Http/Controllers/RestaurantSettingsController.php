<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RestaurantSetting;

class RestaurantSettingsController extends Controller
{
      public function getSettings()
        {
            return response()->json(RestaurantSetting::first());
        }
        
    
       
    
    }


