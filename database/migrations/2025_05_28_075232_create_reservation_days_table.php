<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reservation_days', function (Blueprint $table) {
            $table->id();
              $table->string('name');
                $table->string('phone_number');
             $table->string('suitable_Reservation');
                $table->date('reservation_date');
                     $table->integer('number_of_people');
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reservation_days');
    }
};
