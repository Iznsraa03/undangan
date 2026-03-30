<?php

use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;

// Default welcome route (Generic guest)
Route::get('/', [GuestController::class, 'show'])->name('home');

// Dynamic Guest Route: /to/{guest:slug}
Route::get('/to/{guest:slug}', [GuestController::class, 'show'])->name('invitation.guest');

// Admin Routes (Placeholder for now)
Route::group(['prefix' => 'admin'], function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
    Route::post('/guests', [App\Http\Controllers\AdminController::class, 'storeGuest'])->name('admin.guests.store');
    Route::post('/background', [App\Http\Controllers\AdminController::class, 'uploadBackground'])->name('admin.background.upload');
});
