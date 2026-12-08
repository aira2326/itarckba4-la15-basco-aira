<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Models\Movie;
use App\Models\Genre;

// Home
Route::get('/', function () {
    $movieCount = Movie::count();
    $genreCount = Genre::count();
    return view('home', compact('movieCount', 'genreCount'));
})->name('home');

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// ✅ TAMA: POST lang ang logout — walang GET route!
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Register
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Movies
Route::resource('movies', MovieController::class);
