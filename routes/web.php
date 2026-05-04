<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\DaftarBookingController;
use App\Http\Controllers\LapanganUserController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;

// LANDING PAGE
Route::view('/', 'welcome');

// AUTH PAGE
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', fn() => view('auth.register'));
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);

// Notice
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

// Link klik di email
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

// Resend email
Route::post('/email/verification-notification', function () {
    request()->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// DASHBOARD USER
Route::get('/dashboard', function () {
    return view('user.dashboard');
})->middleware('auth', 'verified');

//DASHBOARD ADMIN
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard-admin', [AdminDashboardController::class, 'index'])->name('dashboard');
});

//CRUD LAPANGAN
Route::resource('lapangan', LapanganController::class);

// Admin booking routes
Route::get('/booking', [DaftarBookingController::class, 'index'])->name('booking.index');
Route::put('/booking/{id}', [DaftarBookingController::class, 'update'])->name('booking.update');
Route::post('/pembayaran/{id}/update', [DaftarBookingController::class, 'updatePembayaran'])->name('pembayaran.update');

// LAPANGAN USER
Route::get('/lapangan-user', [LapanganUserController::class, 'index']);