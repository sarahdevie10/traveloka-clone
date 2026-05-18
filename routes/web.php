<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TravelController;

Route::get('/', [TravelController::class, 'index'])->name('home');
Route::post('/book-now', [TravelController::class, 'bookNow'])->name('book.now');
Route::get('/booking/{bookingCode}', [TravelController::class, 'bookingConfirmation'])->name('booking.confirmation');
Route::get('/search', [TravelController::class, 'searchDestinations'])->name('search.destinations');
Route::get('/destination/{id}', [TravelController::class, 'getDestinationDetail'])->name('destination.detail');
Route::get('/my-bookings', [TravelController::class, 'myBookings'])->name('my.bookings');