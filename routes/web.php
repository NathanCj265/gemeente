<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminController;

// Homepage (using complaints/index.blade.php)
Route::get('/', [ComplaintController::class, 'index'])->name('home');

// Separate complaint page (using welcome.blade.php)
Route::get('/klacht-indienen', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/klacht-indienen', [ComplaintController::class, 'store'])->name('complaints.store');

// Admin routes
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::put('/complaints/{complaint}', [AdminController::class, 'updateStatus'])->name('admin.complaints.update');
    Route::get('/complaints/search', [AdminController::class, 'search'])->name('admin.complaints.search');
});
