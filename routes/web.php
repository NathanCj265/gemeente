<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminController;

// Public routes
Route::get('/', [ComplaintController::class, 'index'])->name('home');
Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');

// Simple admin routes (in production, add proper authentication)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/search', [AdminController::class, 'search'])->name('search');
    Route::get('/map', [AdminController::class, 'map'])->name('map');
    Route::patch('/complaints/{complaint}/status', [AdminController::class, 'updateStatus'])->name('complaints.update-status');
});
