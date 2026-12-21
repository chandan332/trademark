<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::view('/trademark', 'trademark');
Route::view('/copyright', 'copyright');
Route::view('/terms', 'terms');
Route::view('/privacy', 'privacy');
Route::view('/refund', 'refund');

// Only reachable straight after a form submission, so ad conversions are not
// counted for direct visits or refreshes.
Route::get('/thank-you', fn () => session('lead_submitted') ? view('thankyou') : redirect('/'))->name('thankyou');

Route::post('/lead', [LeadController::class, 'store'])->middleware('throttle:leads')->name('lead.store');

// --- Authentication Routes ---
Route::get('/login', [LoginController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login')->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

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
