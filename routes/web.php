<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('books.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Book routes
Route::resource('books', BookController::class)->only(['index']);

// Reservation routes
Route::middleware('auth')->group(function () {
    Route::post('/reservations/return', [ReservationController::class, 'returnBook'])->name('reservations.return');
    Route::resource('reservations', ReservationController::class);
});

require __DIR__.'/auth.php';
