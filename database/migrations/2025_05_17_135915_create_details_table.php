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
        Schema::create('details', function (Blueprint $table) {
            $table->id();
               $table->unsignedInteger('order_id');
           //  $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
             $table->string('customer_name');
            $table->integer('table_number');
              $table->string('name');
            $table->decimal('price_total');
           $table->longText('component'); 
              $table->string('status');//->enum(['waiting','prepared','rejected']);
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
        Schema::dropIfExists('details');
    }
};
