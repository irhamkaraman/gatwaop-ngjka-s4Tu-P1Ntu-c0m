<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PaymentGatewayController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [HomeController::class, 'showBlogPost'])->name('blog.show');

Route::get('/storage-link', function () {
    $targetFolder = base_path() . '/storage/app/public';
    $linkFolder =  $_SERVER['DOCUMENT_ROOT'] . '/storage';

    if (!file_exists($linkFolder)) {
        symlink($targetFolder, $linkFolder);
        return "Storage link successfully created!";
    } else {
        return "Storage link already exists!";
    }
});

// Routes untuk autentikasi pengguna elite/premium
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/verify-otp', [AuthController::class, 'showVerifyOtpForm'])->name('password.verify-otp-form');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('password.verify-otp');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('password.resend-otp');

Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset-form');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Routes yang memerlukan autentikasi anyones
Route::middleware(['auth:anyone', 'check.subscription'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('user.profile.edit');
    Route::put('/dashboard/profile', [DashboardController::class, 'updateProfile'])->name('user.profile.update');
    Route::delete('/dashboard/profile/delete', [DashboardController::class, 'deleteAccount'])->name('user.profile.delete');

    Route::get('/installation-guide', function () {
        return view('installation_guide');
    })->name('installation.guide');

    // Routes untuk pembayaran berlangganan
    Route::prefix('payment')->group(function () {
        Route::get('/', [PaymentGatewayController::class, 'index'])->name('payment.index');
        Route::post('/process', [PaymentGatewayController::class, 'processPayment'])->name('payment.process');
        Route::delete('/pending/{referenceId}', [PaymentGatewayController::class, 'destroyPending'])->name('payment.pending.destroy');
        Route::get('/history', [PaymentGatewayController::class, 'history'])->name('payment.history');
        // Route untuk webhook (POST) dan redirect setelah pembayaran (GET)
        // Route::match(['get', 'post'], '/callback', [PaymentGatewayController::class, 'callback'])
        //     ->withoutMiddleware(['auth:anyone', 'check.subscription'])
        //     ->name('payment.webhook_callback');
    });

    // Routes untuk akses situs berdasarkan langganan
    Route::prefix('sites')->middleware(['subscription.access'])->group(function () {
        Route::get('/', function() {
            return redirect()->route('user.dashboard');
        })->name('sites.index');
        Route::get('/{site}', [App\Http\Controllers\SiteAccessController::class, 'show'])->name('sites.show');
    });
});

Route::get('/optimize-clear', function () {
    Artisan::call('optimize:clear');
    return 'Cache and configuration cleared!';
});

// Test routes for error pages
Route::prefix('test-error')->group(function () {
    Route::get('/419', function() {
        abort(419, 'Page Expired');
    })->name('error.419');

    Route::get('/429', function() {
        abort(429, 'Too Many Requests');
    })->name('error.429');

    Route::get('/500', function() {
        abort(500, 'Server Error');
    })->name('error.500');

    Route::get('/401', function() {
        abort(401, 'Unauthorized');
    })->name('error.401');

    Route::get('/403', function() {
        abort(403, 'Forbidden');
    })->name('error.403');

    Route::get('/404', function() {
        abort(404, 'Not Found');
    })->name('error.404');
});
