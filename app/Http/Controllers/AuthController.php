<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
  /**
   * Show the login form
   */
  public function showLoginForm()
  {
    return view('login');
  }

  /**
   * Handle login request
   */
  public function login(Request $request)
  {
    $credentials = $request->validate([
      'email' => 'required|string',
      'password' => 'required|string',
    ]);

    if (Auth::attempt($credentials)) {
      $request->session()->regenerate();
      return redirect()->intended(route('admin.dashboard'));
    }

    return back()->withErrors([
      'error' => 'Email atau password salah',
    ])->onlyInput('email');
  }

  /**
   * Handle logout request
   */
  public function logout(Request $request)
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
  }
}
