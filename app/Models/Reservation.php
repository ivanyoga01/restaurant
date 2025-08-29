<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
  use HasFactory;

  protected $fillable = [
    'name',
    'email',
    'phone',
    'guest_count',
    'reservation_date',
    'reservation_time',
    'special_request',
    'status'
  ];

  protected $casts = [
    'reservation_date' => 'date',
    'reservation_time' => 'datetime:H:i'
  ];
}
