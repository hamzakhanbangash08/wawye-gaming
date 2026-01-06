<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Home page
Route::get('/', [PageController::class, 'home'])->name('home');

// About page
Route::get('/about', [PageController::class, 'about'])->name('about');

// Services routes
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/', [PageController::class, 'allServices'])->name('all');
    Route::get('/rug-cleaning', [PageController::class, 'rugCleaning'])->name('rug-cleaning');
    Route::get('/carpet', [PageController::class, 'carpet'])->name('carpet');
    Route::get('/upholstery', [PageController::class, 'upholstery'])->name('upholstery');
    Route::get('/blinds', [PageController::class, 'blinds'])->name('blinds');
});
