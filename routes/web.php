<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QRLoginController;
use App\Http\Controllers\QRScannerController;
use App\Http\Controllers\AuthController;

// Authentication Routes
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/qr-login', [AuthController::class, 'showQRLogin'])->name('qr.login.page');
    Route::get('/auth/qr/{qrToken}', [AuthController::class, 'qrLogin'])->name('auth.qr');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/regenerate-qr', [AuthController::class, 'regenerateQR'])->name('regenerate-qr');
});

// QR Scanner Routes (protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/qr-scanner', [QRScannerController::class, 'index'])->name('qr-scanner.index');
    Route::get('/qr-scanner/create', [QRScannerController::class, 'create'])->name('qr-scanner.create');
    Route::post('/qr-scanner', [QRScannerController::class, 'store'])->name('qr-scanner.store');
    Route::get('/qr-scanner/{qrCode}', [QRScannerController::class, 'show'])->name('qr-scanner.show');
    Route::delete('/qr-scanner/{qrCode}', [QRScannerController::class, 'destroy'])->name('qr-scanner.destroy');
    Route::get('/qr-scanner/analytics', [QRScannerController::class, 'analytics'])->name('qr-scanner.analytics');
});

// QR Scanning Routes (public - for scanning QR codes)
Route::get('/scan/{code}', [QRScannerController::class, 'scan'])->name('qr-scanner.scan');
Route::get('/scan-result/{code}', [QRScannerController::class, 'result'])->name('qr-scanner.result');

// Legacy QR Login Routes (keeping for compatibility)
Route::get('/legacy-qr-login/{token}', [QRLoginController::class, 'login'])->name('qr.login');

// Role-based routes
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::view('/student/dashboard', 'student.dashboard')->name('student.dashboard');
});

Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::view('/staff/dashboard', 'staff.dashboard')->name('staff.dashboard');
});

Route::middleware(['auth', 'role:hod'])->group(function () {
    Route::view('/hod/dashboard', 'hod.dashboard')->name('hod.dashboard');
});

Route::middleware(['auth', 'role:warden'])->group(function () {
    Route::view('/warden/dashboard', 'warden.dashboard')->name('warden.dashboard');
});

Route::middleware(['auth', 'role:security'])->group(function () {
    Route::view('/security/dashboard', 'security.dashboard')->name('security.dashboard');
});
