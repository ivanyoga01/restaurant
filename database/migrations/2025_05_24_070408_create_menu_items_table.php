<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::create('menu_items', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->text('description');
      $table->double('price');
      $table->string('image')->nullable();
      $table->boolean('is_featured')->default(false);
      $table->timestamps();
    });
  }

  public function down()
  {
    Schema::dropIfExists('menu_items');
  }
};
