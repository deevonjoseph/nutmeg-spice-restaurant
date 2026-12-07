<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
| Anyone who is not signed in is sent to the login page by the framework
| (see bootstrap/app.php), so the whole site sits behind the login gate the
| brief asks for.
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
| Signing out is a POST, not a GET, so a link in an email or a prefetch
| can never end a session by accident.
*/
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| The site
|--------------------------------------------------------------------------
| The home page is a placeholder on this branch; the real page arrives with
| the page branch, which replaces this route.
*/
Route::get('/', function () {
    return view('pages.home');
})->middleware('auth')->name('home');
