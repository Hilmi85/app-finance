<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Pages\DashboardController;

// Halaman welcome di root "/"
Route::get('/', function () {
    return view('welcome');
});

// Route Login
Route::get('/login', [LoginController::class, 'index']);

// Route Register
Route::get('/register', [RegisterController::class, 'index']);

//Route Dashboard
Route::get('/dashboard', [DashboardController::class, 'index']);

