<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'home'])->name('home');

Route::post('/tempah', [BookingController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('booking.store');
Route::get('/tempah/slot', [BookingController::class, 'slots'])
    ->middleware('throttle:60,1')
    ->name('booking.slots');

// SecurePay posts here (server-to-server and via the customer's browser). CSRF-exempt: see bootstrap/app.php.
Route::post('/bayaran/callback', [PaymentController::class, 'callback'])->middleware('throttle:60,1')->name('payment.callback');
Route::post('/bayaran/kembali', [PaymentController::class, 'return'])->middleware('throttle:30,1')->name('payment.return');
Route::get('/bayaran/kembali/{token}', [PaymentController::class, 'back'])->name('payment.back');

// Customer's order page.
Route::get('/semak', [TrackingController::class, 'form'])->name('track.form');
Route::post('/semak', [TrackingController::class, 'find'])->middleware('throttle:10,1')->name('track.find');
Route::get('/semak/{token}', [TrackingController::class, 'show'])->name('track.show');
Route::post('/semak/{token}/bayar', [TrackingController::class, 'pay'])->middleware('throttle:10,1')->name('track.pay');
Route::post('/semak/{token}/batal', [TrackingController::class, 'cancel'])->middleware('throttle:5,1')->name('track.cancel');
