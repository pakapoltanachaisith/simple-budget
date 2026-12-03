<?php

use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\auth\SessionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
  Route::get('login', [SessionController::class, 'create'])->name('login');
  Route::post('login', [SessionController::class, 'store']);

  Route::get('register', [RegistrationController::class, 'create'])->name('register');
  Route::post('register', [RegistrationController::class, 'store']);
});

Route::post('logout', [SessionController::class, 'destroy'])
  ->name('logout')
  ->middleware('auth');