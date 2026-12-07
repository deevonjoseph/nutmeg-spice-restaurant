<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
| Guests are sent to /login by the framework (see bootstrap/app.php).
| Registration and sign-in stay outside the gate so there is always a way in.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.attempt');

    Route::get('/register', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegistration'])->middleware('throttle:5,1')->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Session
|--------------------------------------------------------------------------
| Signing out is a POST, not a GET, so a link in an email or a browser
| prefetch can never end a session by accident.
*/
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| The website
|--------------------------------------------------------------------------
| Everything a visitor reads sits behind the 'auth' group: reaching any of
| these addresses without a session redirects to the login page, which is
| what the brief asks for.
*/
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/menu', [MenuController::class, 'index'])->name('menu');
    Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');

    Route::get('/contact', [ContactController::class, 'create'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
});
