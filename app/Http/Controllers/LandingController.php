<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class LandingController extends Controller
{
  public function index()
  {
    // Get featured menu items (you can adjust this query as needed)
    $featuredItems = MenuItem::where('is_featured', true)
      ->orderBy('created_at', 'desc')
      ->limit(4)
      ->get();

    return view('landing', compact('featuredItems'));
  }

  public function fullMenu()
  {
    $menuItems = MenuItem::orderBy('created_at', 'desc')
      ->paginate(12); // 12 items per page

    return view('full-menu', compact('menuItems'));
  }
}
