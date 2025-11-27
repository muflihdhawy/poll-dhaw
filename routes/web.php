<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PollController;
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

    // Poll Routes
    Route::resource('polls', PollController::class);
    
    // Additional poll routes
    Route::get('/polls/{poll}/results', [PollController::class, 'results'])->name('polls.results');
    Route::post('/polls/{poll}/vote', [PollController::class, 'vote'])->name('polls.vote');
});

require __DIR__.'/auth.php';