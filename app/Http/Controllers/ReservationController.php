<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email',
      'phone' => 'required',
      'guest_count' => 'required|integer|min:1',
      'reservation_date' => 'required|date|after_or_equal:today',
      'reservation_time' => 'required',
      'special_request' => 'nullable|string'
    ]);

    Reservation::create($validated);

    return back()->with('success', 'Reservasi berhasil dikirim! Kami akan menghubungi Anda untuk konfirmasi.');
  }
}
