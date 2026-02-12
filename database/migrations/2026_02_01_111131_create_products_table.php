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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
              $table->string('title');

    $table->unsignedBigInteger('category_id');
    $table->unsignedBigInteger('sub_category_id');

    $table->decimal('price', 8, 2);
    $table->decimal('discount_price', 8, 2);

    $table->text('description'); // better than string
    $table->string('image');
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
        Schema::dropIfExists('products');
    }
};
