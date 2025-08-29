<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Reservation;
use Carbon\Carbon;

class DashboardController extends Controller
{
  public function index()
  {
    $menuItemCount = MenuItem::count();
    $todayReservations = Reservation::whereDate('reservation_date', today())->count();

    // Monthly reservations (current month)
    $monthlyReservations = Reservation::whereMonth('reservation_date', now()->month)
      ->whereYear('reservation_date', now()->year)
      ->count();

    // Last 7 days reservations data for chart
    $reservationsData = [];
    for ($i = 6; $i >= 0; $i--) {
      $date = Carbon::today()->subDays($i);
      $reservationsData['labels'][] = $date->format('D, M j');
      $reservationsData['data'][] = Reservation::whereDate('reservation_date', $date)->count();
    }

    return view('admin.dashboard', compact(
      'menuItemCount',
      'todayReservations',
      'monthlyReservations',
      'reservationsData'
    ));
  }
}
