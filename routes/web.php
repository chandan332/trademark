<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;

Route::view('/', 'index');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::view('/trademark', 'trademark');
Route::view('/copyright', 'copyright');
Route::view('/terms', 'terms');
Route::view('/privacy', 'privacy');
Route::view('/refund', 'refund');
Route::view('/thank-you', 'thankyou')->name('thankyou');
Route::view('/gst-registration', 'gst')->name('gst.registration');

Route::post('/lead', [LeadController::class, 'store']);

// --- Authentication Routes ---
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Dashboard Routes (Protected by Authentication)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // Lead CRUD
    Route::post('/leads', [AdminController::class, 'store'])->name('leads.store');
    Route::put('/leads/{lead}', [AdminController::class, 'update'])->name('leads.update');
    Route::patch('/leads/{lead}/toggle-status', [AdminController::class, 'toggleContactStatus'])->name('leads.toggle');
    Route::delete('/leads/{lead}', [AdminController::class, 'destroy'])->name('leads.destroy');

    // User (Admin) CRUD
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});
