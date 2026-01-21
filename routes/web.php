<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/contact', function () {
    return view('contact');
});

// Form submission routes
Route::post('/contact/submit', [ContactController::class, 'submitContact'])->name('contact.submit');
Route::post('/booking/submit', [ContactController::class, 'submitBooking'])->name('booking.submit');

// Thank you page - sends email when accessed
Route::get('/thank-you', [ContactController::class, 'thankYou'])->name('thank-you');
