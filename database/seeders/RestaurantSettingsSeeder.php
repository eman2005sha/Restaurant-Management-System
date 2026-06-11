<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class RestaurantSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('restaurant_settings')->insert([
            'address' => 'دمشق، المزة، شارع المثال',
            'phone_number' => '0999999999',
            'email' => 'restaurant@example.com',
            'openning_hours' => 'السبت-الخميس:10:00 صباحا-11:00 مساء , الجمعة:2:00 مساء-12:00 صباحا',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}


