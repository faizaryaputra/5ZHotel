<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController;

// User Controllers
use App\Http\Controllers\User\RoomController as UserRoomController;
use App\Http\Controllers\User\BookingController as UserBookingController;

// Redirect root to user home
Route::get('/', fn () => redirect()->route('user.home'));

// USER ROUTES
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/', function () {
        return view('user.home');
    })->name('home');

    Route::get('/rooms', [UserRoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/{id}', [UserRoomController::class, 'show'])->name('rooms.show');

    Route::get('/bookings/create/{roomId}', [UserBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [UserBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/confirm/{id}', [UserBookingController::class, 'confirm'])->name('bookings.confirm');
    Route::get('/bookings/last', [UserBookingController::class, 'last'])->name('bookings.last');
});

// ADMIN ROUTES
Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('guests', GuestController::class);
    Route::resource('rooms', AdminRoomController::class);
    Route::resource('bookings', AdminBookingController::class);
    Route::resource('payments', PaymentController::class);
    Route::put('bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');
});
