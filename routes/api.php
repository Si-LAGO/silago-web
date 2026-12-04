<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CodPointController;
use App\Http\Controllers\Api\V1\ConfigController;
use App\Http\Controllers\Api\V1\ConversationController;
use App\Http\Controllers\Api\V1\DealController;
use App\Http\Controllers\Api\V1\FavoriteController;
use App\Http\Controllers\Api\V1\InternalCronController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OfferController;
use App\Http\Controllers\Api\V1\PhoneController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - SILAGO
|--------------------------------------------------------------------------
| Semua route API menggunakan prefix /api/v1 dan autentikasi Sanctum.
| Middleware:
|   - auth:sanctum: wajib login
|   - user.active: tolak pengguna suspended
*/

// ─── Publik: tidak perlu login ─────────────────────────────────────────────
Route::prefix('v1')->group(function () {
    Route::get('/app-config', [ConfigController::class, 'index']);

    // Endpoint internal untuk cron pembersihan (secret token).
    Route::middleware('throttle:api')->group(function () {
        Route::post('/internal/chat/purge', [InternalCronController::class, 'purgeChats']);
        Route::post('/internal/notifications/purge', [InternalCronController::class, 'purgeNotifications']);
    });

    // Autentikasi
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:login');
        Route::post('/verify-email', [AuthController::class, 'verifyEmail'])->middleware('throttle:verify-email');
        Route::post('/resend-verification', [AuthController::class, 'resendVerification'])->middleware('throttle:verify-email');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
        Route::post('/login-google', [AuthController::class, 'loginGoogle'])->middleware('throttle:login');
    });

    // Kategori publik
    Route::get('/categories', [CategoryController::class, 'index']);

    // ─── Butuh login + pengguna aktif ────────────────────────────────────────
    Route::middleware(['auth:sanctum', 'user.active', 'throttle:api'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // Profil sendiri
        Route::get('/me', [ProfileController::class, 'me']);
        Route::put('/me', [ProfileController::class, 'update']);
        Route::post('/me/fcm-token', [ProfileController::class, 'updateFcmToken']);
        Route::post('/me/test-push', [ProfileController::class, 'testPushNotification']);

        // Nomor WhatsApp (tanpa OTP, opsional untuk semua pengguna)
        Route::put('/me/phone', [PhoneController::class, 'update']);
        Route::post('/me/phone/visibility', [PhoneController::class, 'updateVisibility']);
        Route::delete('/me/phone', [PhoneController::class, 'destroy']);
        Route::get('/me/summary', [ProfileController::class, 'summary']);
        Route::get('/me/reviews', [ProfileController::class, 'reviews']);
        Route::get('/me/products', [ProductController::class, 'myProducts']);
        Route::get('/me/favorites', [FavoriteController::class, 'index']);

        // Katalog
        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::get('/products/{product}', [ProductController::class, 'show']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);
        Route::post('/products/{product}/renew', [ProductController::class, 'renew']);
        Route::post('/products/{product}/status', [ProductController::class, 'updateStatus']);
        Route::post('/products/{product}/favorite', [FavoriteController::class, 'toggle']);
        Route::post('/products/{product}/report', [ReportController::class, 'reportProduct']);

        // Titik COD
        Route::get('/cod-points', [CodPointController::class, 'index']);

        // Chat dan negosiasi
        Route::get('/conversations', [ConversationController::class, 'index']);
        Route::get('/conversations/unread-count', [ConversationController::class, 'unreadCount']);
        Route::post('/conversations/read-all', [ConversationController::class, 'markAllRead']);
        Route::post('/products/{product}/conversations', [ConversationController::class, 'store']);
        Route::post('/conversations/{conversation}/presence', [ConversationController::class, 'presence']);
        Route::get('/conversations/{conversation}', [ConversationController::class, 'show']);
        Route::get('/conversations/{conversation}/messages', [MessageController::class, 'index']);
        Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store']);
        Route::delete('/conversations/{conversation}/messages/{message}', [MessageController::class, 'destroy']);
        Route::post('/conversations/{conversation}/read', [MessageController::class, 'markRead']);
        Route::post('/conversations/{conversation}/offers', [OfferController::class, 'store']);

        // Penawaran
        Route::post('/offers/{offer}/accept', [OfferController::class, 'accept']);
        Route::post('/offers/{offer}/reject', [OfferController::class, 'reject']);
        Route::post('/offers/{offer}/cancel', [OfferController::class, 'cancel']);

        // Transaksi
        Route::get('/deals', [DealController::class, 'index']);
        Route::get('/deals/{deal}', [DealController::class, 'show']);
        Route::post('/deals/{deal}/qr', [DealController::class, 'generateQr']);
        Route::post('/deals/{deal}/complete', [DealController::class, 'complete']);
        Route::post('/deals/{deal}/cancel', [DealController::class, 'cancel']);
        Route::post('/deals/{deal}/renegotiate', [DealController::class, 'renegotiate']);
        Route::post('/deals/{deal}/review', [ReviewController::class, 'store']);
        Route::post('/deals/{deal}/report', [ReportController::class, 'reportDeal']);

        // Profil publik
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::get('/users/{user}/reviews', [UserController::class, 'reviews']);
        Route::get('/users/{user}/products', [UserController::class, 'products']);
        Route::post('/users/{user}/report', [ReportController::class, 'reportUser']);

        // Notifikasi
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
    });
});
