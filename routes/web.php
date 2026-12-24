<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlagiatController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

// Halaman pilihan "Mulai gratis"
Route::get('/mulai', fn () => view('mulai'))->name('mulai');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.post');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});

Route::get('/cv/create', function () {
    return view('cv.create');
})->name('cv.create');

Route::get('/cv/optimasi', function () {
    return view('cv.optimasi', ['targetPosisi' => 'Product Designer']);
})->name('cv.optimasi');

Route::post('/cv/store', [CvController::class, 'store'])->name('cv.store');
Route::get('/cv/hasil/{cv}', [CvController::class, 'show'])->name('cv.result');
Route::post('/cv/retry/{cv}', [CvController::class, 'retry'])->name('cv.retry');
Route::get('/cv/foto/{cv}', [CvController::class, 'photo'])->name('cv.photo');
Route::get('/cv/checkout/{cv}', [CvController::class, 'checkout'])->name('cv.checkout');
Route::post('/cv/checkout/{cv}', [CvController::class, 'checkoutStore'])->name('cv.checkout.store');
Route::get('/cv/unduh/{cv}', [CvController::class, 'download'])->name('cv.download');

Route::prefix('plagiat')->name('plagiat.')->group(function () {
    Route::get('/create', [PlagiatController::class, 'create'])->name('create');
    Route::post('/store', [PlagiatController::class, 'store'])->name('store');
    Route::get('/hasil/{cek}', [PlagiatController::class, 'show'])->name('show');
});

Route::get('/resume/create', [ResumeController::class, 'create'])->name('resume.create');
Route::post('/resume', [ResumeController::class, 'store'])->name('resume.store');
Route::get('/resume/builder', [ResumeController::class, 'builder'])->name('resume.builder');
Route::post('/resume/blueprint', [ResumeController::class, 'blueprint'])->name('resume.blueprint');
Route::post('/resume/generate', [ResumeController::class, 'generate'])->name('resume.generate');

Route::get('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
Route::post('/payment/token', [PaymentController::class, 'createToken'])->name('payment.token');

Route::post('/cv/checkout/{cv}/qris', [PaymentController::class, 'qris'])->name('cv.qris');
Route::get('/payment/status/{orderId}', [PaymentController::class, 'status'])->name('payment.status');
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])->name('midtrans.callback');