<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Throttling
|--------------------------------------------------------------------------
| Every throttled route passes a third argument naming its own bucket, as in
| 'throttle:5,1,login'. Without that name the framework keys the counter on
| the visitor's address alone, so all guest routes share one tally: a visitor
| who redraws the booking calendar a few times would spend the sign-in
| allowance and be locked out of logging in. The name keeps each route's
| allowance to itself.
*/

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
| Guests are sent to /login by the framework (see bootstrap/app.php).
| Registration and sign-in stay outside the gate so there is always a way in.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1,login')->name('login.attempt');

    Route::get('/register', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegistration'])->middleware('throttle:5,1,register')->name('register.store');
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
| Table reservations
|--------------------------------------------------------------------------
| The one part of the site a visitor can use without signing in. A guest
| who wants a table should not have to make an account first, so these
| routes deliberately sit outside the 'auth' group that wraps the rest of
| the site. The availability check is throttled like the other endpoints
| that answer a lot of small requests.
*/
Route::get('/book', [BookingController::class, 'create'])->name('book.create');
Route::get('/book/availability', [BookingController::class, 'availability'])
    ->middleware('throttle:30,1,availability')->name('book.availability');
Route::post('/book', [BookingController::class, 'store'])
    ->middleware('throttle:10,1,booking')->name('book.store');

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
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1,contact')->name('contact.store');
});

/*
|--------------------------------------------------------------------------
| The dashboard
|--------------------------------------------------------------------------
| Two locks, not one: 'auth' sends a guest to the login page, and 'admin'
| stops a signed-in member who types the address by hand. Every address in
| this group starts with /admin and carries the 'admin.' route prefix.
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // The contact inbox.
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages/{message}/read', [MessageController::class, 'toggleRead'])->name('messages.read');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    // Reservations.
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

    // Menu management.
    Route::get('/menu', [MenuItemController::class, 'index'])->name('menu.index');
    Route::get('/menu/create', [MenuItemController::class, 'create'])->name('menu.create');
    Route::post('/menu', [MenuItemController::class, 'store'])->name('menu.store');
    Route::get('/menu/{menuItem}/edit', [MenuItemController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{menuItem}', [MenuItemController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu.destroy');
});
