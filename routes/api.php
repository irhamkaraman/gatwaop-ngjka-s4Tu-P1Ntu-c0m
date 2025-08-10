<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SiteController;
use App\Http\Controllers\Api\CookieFileController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SiteDetailController;
use App\Http\Controllers\Api\V2\AuthController as AuthV2Controller;
use App\Http\Controllers\Api\V2\SiteController as SiteV2Controller;
use App\Http\Controllers\Api\V2\SiteAccountController;
use App\Http\Controllers\Api\V2\ImportantInfoController;
use App\Http\Controllers\Api\V2\ExtensionAuthController;
use App\Http\Controllers\Api\V2\ExtensionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentLinkController;
use App\Http\Controllers\Web\PaymentGatewayController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Server is running',
        'timestamp' => now()->toISOString()
    ]);
});

Route::post('/webhook/mayar', [PaymentGatewayController::class, 'callback'])
    ->name('payment.webhook_callback');

// Protected routes for v1
Route::middleware(['auth:sanctum', 'check.subscription'])->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/force-logout', [AuthController::class, 'forceLogout']);

    // Categories routes
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{identifier}', [CategoryController::class, 'show']);
    Route::get('/categories/{identifier}/sites', [CategoryController::class, 'getSites']);

    // Sites routes
    Route::get('/sites', [SiteController::class, 'index']);
    Route::post('/sites', [SiteController::class, 'store']);
    Route::get('/sites/{id}', [SiteController::class, 'show']);
    Route::get('/sites/{id}/cookies', [SiteController::class, 'getSiteCookies']);
    Route::post('/sites/cookies', [SiteController::class, 'getCookies']);

    // Cookie file management routes
    Route::post('/sites/{id}/cookie-file', [CookieFileController::class, 'uploadCookieFile']);
    Route::get('/sites/{id}/cookie-file', [CookieFileController::class, 'downloadCookieFile']);
    Route::delete('/sites/{id}/cookie-file', [CookieFileController::class, 'deleteCookieFile']);
});

// Default user route (optional)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API V2 Routes
Route::prefix('v2')->group(function () {
    // Public routes
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'message' => 'Server is running',
            'version' => 'v2',
            'timestamp' => now()->toISOString()
        ]);
    });

    // Extension authentication routes with web middleware for session access
    Route::middleware(['web'])->group(function () {
        Route::get('/extension/check-version/{version?}', [ExtensionController::class, 'checkVersion'])->where('version', '.*');
        Route::get('/extension/check-session', [ExtensionAuthController::class, 'checkWebsiteSession']);
        Route::get('/extension/session-info', [ExtensionAuthController::class, 'getSessionInfo']);
        Route::get('/extension/sites', [ExtensionAuthController::class, 'getSites']);
        Route::post('/extension/check-localstorage-auth', [ExtensionAuthController::class, 'checkLocalStorageAuth']);
    });

    // Public Important Info routes
    Route::get('/important-info', [ImportantInfoController::class, 'index']);
    Route::get('/important-info/{id}', [ImportantInfoController::class, 'show']);
    Route::get('/important-info/type/{type}', [ImportantInfoController::class, 'getByType']);

    // Protected routes
    Route::middleware(['auth'])->group(function () {
        // Sites routes
        Route::get('/sites', [SiteV2Controller::class, 'index']);
        Route::post('/sites', [SiteV2Controller::class, 'store']);
        Route::get('/sites/{id}', [SiteV2Controller::class, 'show']);
        Route::get('/sites/{id}/cookies', [SiteV2Controller::class, 'getSiteCookies']);
        Route::post('/sites/cookies', [SiteV2Controller::class, 'getCookies']);

        // Important Info routes (moved to public routes above)

        // Site Detail routes (for extension with multiple JSON files)
        Route::get('/site-details', [SiteDetailController::class, 'getAllSites']);
        Route::get('/site-details/{siteId}', [SiteDetailController::class, 'getSiteDetail']);
        Route::get('/json-files/{jsonFileId}/cookies', [SiteDetailController::class, 'getJsonFileCookies']);

        // Site Accounts routes
        Route::get('/site-accounts/{siteId}', [SiteAccountController::class, 'getSiteAccounts']);
    });
});
