<?php

use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WatchlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/movies', [MovieController::class, 'index'])
    ->middleware('auth')
    ->name('movies.index');

Route::get('/watchlist', [WatchlistController::class, 'index'])
    ->middleware('auth')
    ->name('watchlist.index');

Route::post('/watchlist', [WatchlistController::class, 'store'])
    ->middleware('auth')
    ->name('watchlist.store');

Route::patch('/watchlist/{watchlist}', [WatchlistController::class, 'update'])
    ->middleware('auth')
    ->name('watchlist.update');

Route::delete('/watchlist/{watchlist}', [WatchlistController::class, 'destroy'])
    ->middleware('auth')
    ->name('watchlist.destroy');

require __DIR__.'/auth.php';