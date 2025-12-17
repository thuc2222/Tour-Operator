<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\TourItineraryController;
use App\Http\Controllers\BookingController;

Route::get('/booking/{id}/download-invoice', [PdfController::class, 'downloadInvoice'])->name('booking.invoice');
Route::get('/bookings/{booking}/print', [BookingController::class, 'print'])->name('booking.print');

Route::get('/admin/tours/{id}/itinerary', [TourItineraryController::class, 'show'])
    ->middleware('auth')
    ->name('tour.itinerary');

Route::get('lang/{locale}', function ($locale) {
    abort_unless(in_array($locale, ['vi', 'en', 'fr']), 404);

    session(['locale' => $locale]);
    app()->setLocale($locale);

    return back();
})->name('lang.switch');

Route::get('/', function () {
    return view('welcome');
});
