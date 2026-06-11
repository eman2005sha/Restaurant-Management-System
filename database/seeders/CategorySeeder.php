<?php

namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       Category::create([
         'name' => 'مقبلات',
         'image' => 'storage\app\public\category_picture\مقبلات.jpg',
       
       ]);
       Category::create([
        'name' => 'مشروبات',
         'image' => 'storage\app\public\category_picture\مشروبات.jpg',
       ]); 
        
        Category::create([
          'name' => 'اطباق شرقية',
         'image' => 'storage\app\public\category_picture\اطباق شرقية.jpg',
        
        ]);
        Category::create([
            'name' => 'الحلويات التقليدية',
           'image' => 'storage\app\public\category_picture\الحلويات التقليدية.jpg',
        ]);
       

    }
}
