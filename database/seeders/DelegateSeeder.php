<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Delegate;
class DelegateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      $delegates= [ 
['name'=>'محمد الدرويش' , 'phone'=>'0991234567'],
['name'=>'انس الجابر'   , 'phone'=>'0995556236'],
['name'=>'رامي المحمد'  , 'phone'=>'0994567895'],
['name'=>'فاطمة خالد'   , 'phone'=>'0922225236'],
        ];
        foreach($delegates as $data){
            Delegate::create($data);
        }
    }
}
