<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\TicketController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\CommentController;

Route::prefix('v1')->group(function () {

    /* ─── عمومی ─── */
    Route::get('home',            [HomeController::class, 'index']);
    Route::get('categories',      [CategoryController::class, 'index']);
    Route::get('categories/{slug}', [CategoryController::class, 'show']);
    Route::get('products',        [ProductController::class, 'index']);
    Route::get('products/{slug}', [ProductController::class, 'show']);
    Route::get('blog',            [PostController::class, 'index']);
    Route::get('blog/{slug}',     [PostController::class, 'show']);
    Route::get('search',          [SearchController::class, 'index']);

    /* ─── نظر محصول ─── */
    Route::post('products/{productId}/comments', [CommentController::class, 'storeProduct']);

    /* ─── سفارش و پرداخت ─── */
    Route::get('orders/{trackingCode}',      [OrderController::class, 'show']);
    Route::post('orders/{trackingCode}/pay', [PaymentController::class, 'pay']);

    /* ─── Auth ─── */
    Route::post('auth/send-otp',   [AuthController::class, 'sendOtp']);
    Route::post('auth/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('auth/resend-otp', [AuthController::class, 'resendOtp']);

    /* ─── Checkout (سبد در اپ است؛ items در بدنه) ─── */
    Route::post('checkout/preview',          [CheckoutController::class, 'index']);
    Route::post('checkout',                  [CheckoutController::class, 'store']);
    Route::post('checkout/shipping-estimate',[CheckoutController::class, 'shippingEstimate']);

    /* ─── احراز هویت لازم ─── */
    Route::middleware('auth:sanctum')->group(function () {

        Route::get('auth/me',      [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::get('account/dashboard', [AccountController::class, 'dashboard']);
        Route::get('account/profile',   [AccountController::class, 'profile']);
        Route::put('account/profile',   [AccountController::class, 'updateProfile']);
        Route::get('account/orders',    [AccountController::class, 'orders']);

        Route::get('tickets',                  [TicketController::class, 'index']);
        Route::get('tickets/create-data',      [TicketController::class, 'createData']);
        Route::post('tickets',                 [TicketController::class, 'store']);
        Route::get('tickets/{ticket}',         [TicketController::class, 'show']);
        Route::post('tickets/{ticket}/reply',  [TicketController::class, 'reply']);
        Route::post('tickets/{ticket}/close',  [TicketController::class, 'close']);
        Route::post('tickets/{ticket}/reopen', [TicketController::class, 'reopen']);
    });
});