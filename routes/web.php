<?php

use Illuminate\Support\Facades\Route;

/* ──────────────────────────────────────────────
   Front Controllers
   ────────────────────────────────────────────── */
use App\Http\Controllers\Front\AccountController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CategoryController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\CommentController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\PaymentController;
use App\Http\Controllers\Front\PostController;
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\Front\SearchController;
use App\Http\Controllers\Front\TicketController;


/*
|==========================================================================
| 1. Authentication — OTP (only for guests)
|==========================================================================
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',          [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login/send',    [AuthController::class, 'sendOtp'])->middleware('throttle:6,1')->name('login.send');
    Route::get('/login/verify',   [AuthController::class, 'showVerify'])->name('login.verify');
    Route::post('/login/verify',  [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('login.verify.post');
    Route::post('/login/resend',  [AuthController::class, 'resend'])->middleware('throttle:3,1')->name('login.resend');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|==========================================================================
| 2. Account (authenticated)
|==========================================================================
*/
Route::middleware('auth')
    ->prefix('account')
    ->name('account.')
    ->controller(AccountController::class)
    ->group(function () {
        Route::get('/',          'dashboard')->name('dashboard');
        Route::get('/orders',    'orders')->name('orders');
        Route::get('/profile',   'editProfile')->name('profile');
        Route::patch('/profile', 'updateProfile')->name('profile.update');
    });


/*
|==========================================================================
| 3. Payment (public — guest + auth, with tracking_code)
|==========================================================================
| - Uses tracking_code instead of id → non-guessable URL
| - Ownership check (if logged in) happens INSIDE the controller
| - callback has NO auth — session may be lost between gateway and site
*/
Route::get('/pay/order/{order:tracking_code}', [PaymentController::class, 'pay'])
    ->name('payment.pay');

Route::get('/payment/callback/{order:tracking_code}/{gateway?}', [PaymentController::class, 'callback'])
    ->name('payment.callback');


/*
|==========================================================================
| 4. Home & Blog
|==========================================================================
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('blog')->name('blog.')->controller(PostController::class)->group(function () {
    Route::get('/',       'index')->name('index');
    Route::get('/{slug}', 'show')->name('show');
});


/*
|==========================================================================
| 5. Tickets (authenticated)
|==========================================================================
*/
Route::middleware('auth')
    ->prefix('tickets')
    ->name('tickets.')
    ->controller(TicketController::class)
    ->group(function () {
        Route::get('/',                 'index')->name('index');
        Route::get('/create',           'create')->name('create');
        Route::post('/',                'store')->name('store');
        Route::get('/{ticket}',         'show')->name('show');
        Route::post('/{ticket}/reply',  'reply')->name('reply');
        Route::post('/{ticket}/close',  'close')->name('close');
        Route::post('/{ticket}/reopen', 'reopen')->name('reopen');
    });


/*
|==========================================================================
| 6. Products & Categories (public)
|==========================================================================
*/
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/product/{slug}', [ProductController::class, 'show'])
    ->name('products.show')
    ->where('slug', '[A-Za-z0-9\-\p{L}]+');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

Route::get('/category/{slug}', [CategoryController::class, 'show'])
    ->name('categories.show')
    ->where('slug', '[A-Za-z0-9\-\p{L}]+');


/*
|==========================================================================
| 7. Cart (public — session-based)
|==========================================================================
*/
Route::prefix('cart')->name('cart.')->controller(CartController::class)->group(function () {
    Route::get('/',                     'index')->name('index');
    Route::post('/add/{product}',       'add')->name('add')->whereNumber('product');
    Route::patch('/update/{productId}', 'update')->name('update')->whereNumber('productId');
    Route::delete('/remove/{productId}', 'remove')->name('remove')->whereNumber('productId');
    Route::delete('/clear',             'clear')->name('clear');
});


/*
|==========================================================================
| 8. Checkout (public — guest checkout supported)
|==========================================================================
*/
Route::prefix('checkout')->name('checkout.')->controller(CheckoutController::class)->group(function () {
    Route::get('/',                   'index')->name('index');
    Route::post('/',                  'store')->name('store');
    Route::post('/shipping-estimate', 'shippingEstimate')->name('shipping-estimate');
});


/*
|==========================================================================
| 9. Comments (public with throttle)
|==========================================================================
*/
Route::post('/product/{product}/comment', [CommentController::class, 'storeProduct'])
    ->middleware('throttle:10,1')
    ->name('products.comment.store')
    ->whereNumber('product');


/*
|==========================================================================
| 10. Order Tracking (public — with tracking_code)
|==========================================================================
*/
Route::get('/order/success/{tracking}', [OrderController::class, 'success'])
    ->name('order.success');

Route::prefix('track')->name('orders.')->controller(OrderController::class)->group(function () {
    Route::get('/',  'track')->name('track');
    Route::post('/', 'show')->name('show');
});


/*
|==========================================================================
| 11. Search (public)
|==========================================================================
*/
Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::get('/payment/failed/{order:tracking_code}', [PaymentController::class, 'failed'])
    ->name('payment.failed');