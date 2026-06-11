<?php

namespace Database\Seeders;
use App\Models\Meal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       

       Meal::create([
            'name' => 'تبولة',
           'price'=>'23',
           'component'=>'تتكون من طماطم + خيار + بصل + ليمون +زيت زيتون',
           'category_id'=>'1',
            'image' => 'storage\app\public\meal_picture\تبولة.jpg',
           
          ]);

          Meal::create([
            'name' => 'حمص',
           'price'=>'30',
          'component'=>'تتكون من زيت زيتون + حمص + ثوم + ليمون',
           'category_id'=>'1',
            'image' => 'storage\app\public\meal_picture\حمص.jpg',
      
          ]);
          Meal::create([
             'name' => 'فتوش',
           'price'=>'36',
          'component'=>'تتكون من فطر + طماطم + خضار + ليمون + قرمش + بصل',
           'category_id'=>'1',
            'image' => 'storage\app\public\meal_picture\فتوش.jpg',
          ]);
          Meal::create([
             'name' => 'فول مدمس',
           'price'=>'10',
          'component'=>' تتكون من حمص مهروس + زيت الزيتون + عصير الليمون ',
           'category_id'=>'1',
            'image' => 'storage\app\public\meal_picture\فول مدمس.jpg',
          ]);
          Meal::create([
            'name' => 'سلطة',
           'price'=>'7',
          'component'=>'تتكون من برغل + بقدونس + خضار + طماطم + ليمون ',
           'category_id'=>'1',
            'image' => 'storage\app\public\meal_picture\سلطة.jpg',
          ]);
           Meal::create([
            'name' => 'متبل',
           'price'=>'39',
          'component'=>'  تتكون من متبل باذنجان + طماطم + بصل + زيت زيتون + عصير ليمون ',
           'category_id'=>'1',
            'image' => 'storage\app\public\meal_picture\متبل.jpg',
          ]);
           Meal::create([
            'name' => 'جمبري مقلي',
           'price'=>'12',
          'component'=>' تتكون من جمبري متبل + مغمور بالقلي + حمص ناعم ',
           'category_id'=>'1',
            'image' => 'storage\app\public\meal_picture\جمبري مقلي.jpg',
          ]);
           Meal::create([
            'name' => 'فطائر سبانخ',
           'price'=>'50',
          'component'=>'تتكون من عجينة مقرمشة + خليط سبانخ + جبنة  ',
           'category_id'=>'1',
            'image' => 'storage\app\public\meal_picture\فطائر سبانخ.jpg',
          ]);
          
          Meal::create([
            'name' => 'عصير برتقال',
           'price'=>'9',
          'component'=>'تتكون من عصير برتقال طبيعي متنوع المنكهات ',
           'category_id'=>'2',
            'image' => 'storage\app\public\meal_picture\عصير برتقال.jpg',
          ]);
          
          Meal::create([
            'name' => 'عصير تفاح',
           'price'=>'30',
          'component'=>'تتكون من عصير تفاح طبيعي متنوع المنكهات ',
           'category_id'=>'2',
            'image' => 'storage\app\public\meal_picture\عصير تفاح.jpg',
          ]);
          
          Meal::create([
            'name' => 'شاي اخضر ',
           'price'=>'55',
          'component'=>'تتكون من شاي الاخضر الطبيعي + نعناع + عسل',
           'category_id'=>'2',
            'image' => 'storage\app\public\meal_picture\شاي اخضر.jpg',
          ]);
          
          Meal::create([
             'name' => ' كابتشينو',
           'price'=>'80',
          'component'=>' تتكون من قهوة اسبربسو + حليب ساخن + رغوة',
           'category_id'=>'2',
            'image' => 'storage\app\public\meal_picture\كابتشينو.jpg',
          ]);
          
        Meal::create([
            'name' => ' بيرا بلجيكتية',
           'price'=>'100',
          'component'=>'تتكون من بيرا بلجيكتية + نكهات متنوعة + نكهات ملونة ',
           'category_id'=>'2',
            'image' => 'storage\app\public\meal_picture\بيرا بلجيكتية.jpg',
          ]);
          
          Meal::create([
            'name' => '  قهوة عربية',
           'price'=>'88',
          'component'=>'تتكون من حبات القهوة تقليدية + هيل  ',
           'category_id'=>'2',
            'image' => 'storage\app\public\meal_picture\قهوة عربية.jpg',
          ]);
          
          Meal::create([
            'name' => ' شراب الفراولة ',
           'price'=>'20',
          'component'=>' تتكون من عصير الفراولة + سكر + ماء + ثلج  ',
           'category_id'=>'2',
            'image' => 'storage\app\public\meal_picture\شراب الفراولة.jpg',
          ]);
          
          Meal::create([
            'name' => ' مارغريتا ',
           'price'=>'100',
          'component'=>' تتكون من تيكيلا + عصير ليمون + مكون حلو  ',
           'category_id'=>'2',
            'image' => 'storage\app\public\meal_picture\مارغريتا.jpg',
          ]);
          
          Meal::create([
             'name' => 'كبة',
           'price'=>'5',
          'component'=>'برغل، لحم، بصل',
           'category_id'=>'3',
            'image' => 'storage\app\public\meal_picture\كبة.jpg',
          ]);
          
          Meal::create([
            'name' => 'سمك',
           'price'=>'10',
          'component'=>' سمك مشوي',
           'category_id'=>'3',
            'image' => 'storage\app\public\meal_picture\سمك.jpg',
          ]);
          
          Meal::create([
             'name' => 'مندي',
           'price'=>'12',
          'component'=>'أرز، دجاج، بهارات',
           'category_id'=>'3',
            'image' => 'storage\app\public\meal_picture\مندي.jpg',
          ]);
          
          Meal::create([
             'name' => 'كباب',
           'price'=>'8',
          'component'=>'لحم مشوي',
           'category_id'=>'3',
            'image' => 'storage\app\public\meal_picture\كباب.jpg',
          ]);
          
          Meal::create([
             'name' => 'باستا',
           'price'=>'7',
          'component'=>'مكرونة، جبن، صلصة',
           'category_id'=>'3',
            'image' => 'storage\app\public\meal_picture\باستا.jpg',
          ]);
          
Meal::create([
             'name' => 'يلنجي',
           'price'=>'6',
          'component'=>'ورق عنب، خضار',
           'category_id'=>'3',
            'image' => 'storage\app\public\meal_picture\يلنجي.jpg',
          ]);
          

          Meal::create([
             'name' => 'محاشي',
           'price'=>'9',
          'component'=>'خضار محشوة',
           'category_id'=>'3',
            'image' => 'storage\app\public\meal_picture\محاشي.jpg',
          ]);
          
Meal::create([
             'name' => 'برغر',
           'price'=>'5',
          'component'=>'لحم، خبز، خضار',
           'category_id'=>'3',
            'image' => 'storage\app\public\meal_picture\همبرغر.jpg',
          ]);
          



 Meal::create([
             'name' => ' مبرومة',
           'price'=>'6',
          'component'=>'مكسرات، قطر',
           'category_id'=>'4',
            'image' => 'storage\app\public\meal_picture\مبرومة.jpg',
          ]);
           Meal::create([
             'name' => 'حلو عربي',
           'price'=>'8',
          'component'=>'عجينة، سكر',
           'category_id'=>'4',
            'image' => 'storage\app\public\meal_picture\حلو عربي.jpg',
          ]);
           Meal::create([
             'name' => 'معمول',
           'price'=>'5',
          'component'=>'تمر، عجين',
           'category_id'=>'4',
             'image' => 'storage\app\public\meal_picture\معمول.jpg',
          ]);
           Meal::create([
             'name' => ' هريسة',
           'price'=>'5',
          'component'=>'سميد، سكر',
           'category_id'=>'4',
             'image' => 'storage\app\public\meal_picture\هريسة.jpg',
          ]);
           Meal::create([
             'name' => ' محلاية',
           'price'=>'8',
          'component'=>'سكر, كريمة , حليب',
           'category_id'=>'4',
             'image' => 'storage\app\public\meal_picture\محلاية.jpg',
          ]);

 Meal::create([
             'name' => 'حلاوة الجبن',
           'price'=>'7',
          'component'=>'جبن، سميد',
           'category_id'=>'4',
             'image' => 'storage\app\public\meal_picture\حلاوة الجبن.jpg',
          ]);

 Meal::create([
             'name' => 'نابلسية ',
           'price'=>'8',
          'component'=>' جبن، كنافة',
           'category_id'=>'4',
             'image' => 'storage\app\public\meal_picture\نابلسية.jpg',
          ]);

 Meal::create([
             'name' => 'عوامة ',
           'price'=>'4',
          'component'=>'عجين مقلي',
           'category_id'=>'4',
             'image' => 'storage\app\public\meal_picture\عوامة.jpg',
          ]);














    }
}
