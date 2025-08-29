<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/menu', [LandingController::class, 'fullMenu'])->name('menu.full');
Route::post('/reservations', [\App\Http\Controllers\ReservationController::class, 'store'])->name('reservations.store');

// Admin Menu Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
  Route::resource('menu', \App\Http\Controllers\Admin\MenuItemController::class);

  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  Route::resource('reservations', \App\Http\Controllers\Admin\ReservationController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
  Route::post('reservations/{reservation}/update-status', [\App\Http\Controllers\Admin\ReservationController::class, 'updateStatus'])->name('reservations.update-status');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');