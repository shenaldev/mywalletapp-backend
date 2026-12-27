<?php

use App\Http\Controllers\Dashboard\CategoriesController;
use App\Http\Controllers\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->name('dashboard.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // CATEGORY ROUTES
    Route::patch('categories/{category}/move', [CategoriesController::class, 'move'])->name('categories.move');
    Route::resource('categories', CategoriesController::class)->only(['index', 'store', 'update', 'destroy']);
});
