<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::create('reservations', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->string('email');
      $table->string('phone');
      $table->integer('guest_count');
      $table->date('reservation_date');
      $table->time('reservation_time');
      $table->text('special_request')->nullable();
      $table->string('status')->default('pending'); // pending, confirmed, cancelled, completed
      $table->timestamps();
    });
  }

  public function down()
  {
    Schema::dropIfExists('reservations');
  }
};
