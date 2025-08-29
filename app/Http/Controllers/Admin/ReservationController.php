<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
  public function index()
  {
    $reservations = Reservation::all();
    return view('admin.reservations.index', compact('reservations'));
  }

  public function updateStatus(Request $request, Reservation $reservation)
  {
    $request->validate([
      'status' => 'required|in:pending,confirmed,cancelled,completed'
    ]);

    $reservation->update(['status' => $request->status]);

    return back()->with('success', 'Status reservasi berhasil diperbarui');
  }
}
