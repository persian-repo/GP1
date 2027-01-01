<?php

use Illuminate\Support\Facades\Route;

/* ═══════════════════════════════════════════
   Admin Controllers
   ═══════════════════════════════════════════ */
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ProductKeyFeatureController;
use App\Http\Controllers\Admin\SpecificationGroupController;
use App\Http\Controllers\Admin\SpecificationItemController;

use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PostCategoryController;
use App\Http\Controllers\Admin\PostTagController;
use App\Http\Controllers\Admin\PostImageController;

use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\HomePageSectionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TicketController;

use App\Http\Controllers\Admin\SettingsController;


/*
|==========================================================================
| 1. Admin Auth (guest only)
|==========================================================================
*/
Route::middleware('guest')->group(function () {
    Route::get('login',  [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminLoginController::class, 'login'])->name('login.submit');
});


/*
|==========================================================================
| 2. Protected Admin Routes (auth required)
|==========================================================================
*/
Route::middleware(['auth'])->group(function () {

    /* ──────────────────────────────────────
       Dashboard
       ────────────────────────────────────── */
    Route::get('/', [DashboardController::class, 'index'])
        ->middleware('permission:view dashboard')
        ->name('dashboard');

    Route::post('logout', [AdminLoginController::class, 'logout'])
        ->name('logout');


    /* ──────────────────────────────────────
       Tickets
       ────────────────────────────────────── */
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/',                                                          [TicketController::class, 'index'])->name('index');
        Route::get('/{ticket}',                                                  [TicketController::class, 'show'])->name('show');
        Route::post('/{ticket}/reply',                                           [TicketController::class, 'reply'])->name('reply');
        Route::patch('/{ticket}',                                                [TicketController::class, 'update'])->name('update');
        Route::post('/{ticket}/close',                                           [TicketController::class, 'close'])->name('close');
        Route::post('/{ticket}/reopen',                                          [TicketController::class, 'reopen'])->name('reopen');
        Route::delete('/{ticket}',                                               [TicketController::class, 'destroy'])->name('destroy');
        Route::delete('/{ticket}/messages/{message}',                            [TicketController::class, 'deleteMessage'])->name('messages.destroy');
        Route::delete('/{ticket}/messages/{message}/attachments/{attachment}',   [TicketController::class, 'deleteAttachment'])->name('attachments.destroy');
    });


    /* ──────────────────────────────────────
       Roles (manage roles permission)
       ────────────────────────────────────── */
    Route::middleware('permission:manage roles')->group(function () {
        Route::resource('roles', RoleController::class)->except(['show']);
    });


    /* ──────────────────────────────────────
       Users (manage users permission)
       ────────────────────────────────────── */
    Route::middleware('permission:manage users')->group(function () {
        Route::resource('users', UserController::class);

        Route::post('users/{user}/activate',   [UserController::class, 'activate'])->name('users.activate');
        Route::post('users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    });

    Route::middleware('permission:manage settings')->group(function () {
    Route::get('settings',  [SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings',  [SettingsController::class, 'update'])->name('settings.update');
    });


    /* ──────────────────────────────────────
       Categories (manage categories permission)
       ────────────────────────────────────── */
    Route::resource('categories', CategoryController::class)
        ->middleware('permission:manage categories');


    /* ──────────────────────────────────────
       Products (manage products permission)
       ────────────────────────────────────── */
    Route::middleware('permission:manage products')->group(function () {
        Route::get('products/{product}/quick-data', [ProductController::class, 'quickData'])
        ->name('products.quick-data');
        Route::resource('products', ProductController::class);

        Route::patch('products/{product}/toggle-active', [ProductController::class, 'toggleActive'])
            ->name('products.toggle-active');

        Route::prefix('products/{product}')->group(function () {

            /* ─── تصاویر محصول ─── */
            Route::post('images',                    [ProductImageController::class, 'store'])->name('products.images.store');
            Route::put('images/{image}',             [ProductImageController::class, 'update'])->name('products.images.update');
            Route::delete('images/{image}',          [ProductImageController::class, 'destroy'])->name('products.images.destroy');
            Route::post('images/{image}/set-main',   [ProductImageController::class, 'setMain'])->name('products.images.set-main');
            Route::post('images/reorder',            [ProductImageController::class, 'reorder'])->name('products.images.reorder');

            /* ─── ویژگی‌های کلیدی ─── */
            Route::post('features',                  [ProductKeyFeatureController::class, 'store'])->name('products.features.store');
            Route::put('features/{feature}',         [ProductKeyFeatureController::class, 'update'])->name('products.features.update');
            Route::delete('features/{feature}',      [ProductKeyFeatureController::class, 'destroy'])->name('products.features.destroy');
            Route::post('features/reorder',          [ProductKeyFeatureController::class, 'reorder'])->name('products.features.reorder');

            /* ─── گروه‌های مشخصات ─── */
            Route::post('spec-groups',               [SpecificationGroupController::class, 'store'])->name('products.spec-groups.store');
            Route::put('spec-groups/{group}',        [SpecificationGroupController::class, 'update'])->name('products.spec-groups.update');
            Route::delete('spec-groups/{group}',     [SpecificationGroupController::class, 'destroy'])->name('products.spec-groups.destroy');
            Route::post('spec-groups/reorder',       [SpecificationGroupController::class, 'reorder'])->name('products.spec-groups.reorder');

            /* ─── آیتم‌های مشخصات ─── */
            Route::post('spec-groups/{group}/items',             [SpecificationItemController::class, 'store'])->name('products.spec-groups.items.store');
            Route::put('spec-groups/{group}/items/{item}',       [SpecificationItemController::class, 'update'])->name('products.spec-groups.items.update');
            Route::delete('spec-groups/{group}/items/{item}',    [SpecificationItemController::class, 'destroy'])->name('products.spec-groups.items.destroy');
            Route::post('spec-groups/{group}/items/reorder',     [SpecificationItemController::class, 'reorder'])->name('products.spec-groups.items.reorder');
        });
    });


    /* ──────────────────────────────────────
       Posts (manage posts permission)
       ────────────────────────────────────── */
    Route::middleware('permission:manage posts')->group(function () {

        /* ─── آپلود تصویر برای ویرایشگر محتوا ─── */
        Route::post('posts/upload-content-image', [PostController::class, 'uploadContentImage'])
            ->name('posts.upload-content-image');

        Route::resource('posts', PostController::class);
        Route::resource('post-categories', PostCategoryController::class);
        Route::resource('post-tags', PostTagController::class);

        Route::post('posts/{post}/images', [PostImageController::class, 'store'])->name('posts.images.store');
        Route::put('posts/{post}/images/{image}', [PostImageController::class, 'update'])->name('posts.images.update');
        Route::delete('posts/{post}/images/{image}', [PostImageController::class, 'destroy'])->name('posts.images.destroy');
    });


    /* ──────────────────────────────────────
       Comments (manage comments permission)
       ────────────────────────────────────── */
    Route::middleware('permission:manage comments')->group(function () {

        // Bulk routes باید قبل از resource تعریف شوند تا با {comment} تداخل نکنند
        Route::post('comments/bulk-approve',   [CommentController::class, 'bulkApprove'])->name('comments.bulk-approve');
        Route::post('comments/bulk-unapprove', [CommentController::class, 'bulkUnapprove'])->name('comments.bulk-unapprove');
        Route::delete('comments/bulk-destroy', [CommentController::class, 'bulkDestroy'])->name('comments.bulk-destroy');

        Route::resource('comments', CommentController::class);

        Route::post('comments/{comment}/approve',   [CommentController::class, 'approve'])->name('comments.approve');
        Route::post('comments/{comment}/unapprove', [CommentController::class, 'unapprove'])->name('comments.unapprove');
        Route::post('comments/{comment}/reply',     [CommentController::class, 'reply'])->name('comments.reply');
    });


    /* ──────────────────────────────────────
       Orders
       ────────────────────────────────────── */
    Route::middleware('permission:view orders')->group(function () {

        Route::get('orders',         [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');

        Route::middleware('permission:update orders')->group(function () {
            Route::get('orders/{order}/edit',    [OrderController::class, 'edit'])->name('orders.edit');
            Route::put('orders/{order}',         [OrderController::class, 'update'])->name('orders.update');
            Route::delete('orders/{order}',      [OrderController::class, 'destroy'])->name('orders.destroy');

            Route::post('orders/{order}/cancel',      [OrderController::class, 'cancel'])->name('orders.cancel');
            Route::post('orders/{order}/complete',    [OrderController::class, 'complete'])->name('orders.complete');
            Route::post('orders/{order}/mark-paid',   [OrderController::class, 'markPaid'])->name('orders.mark-paid');
            Route::post('orders/{order}/mark-pending', [OrderController::class, 'markPending'])->name('orders.mark-pending');
        });
    });


    /* ──────────────────────────────────────
       Customers
       ────────────────────────────────────── */
    Route::resource('customers', CustomerController::class);

    Route::post('customers/{customer}/activate',   [CustomerController::class, 'activate'])->name('customers.activate');
    Route::post('customers/{customer}/deactivate', [CustomerController::class, 'deactivate'])->name('customers.deactivate');


    /* ──────────────────────────────────────
       Page Sections (home + blog) — manage homepage permission
       ──────────────────────────────────────
    */
    Route::middleware('permission:manage homepage')->group(function () {

        /* ─── صفحه اصلی ─── */
        Route::prefix('home-page-sections')
            ->name('home-page-sections.')
            ->controller(HomePageSectionController::class)
            ->group(function () {
                Route::get('/',         'index')->name('index');
                Route::post('/',        'store')->name('store');
                Route::post('/reorder', 'reorder')->name('reorder');

                Route::patch('/{section}',             'update')->name('update');
                Route::post('/{section}/quick-toggle', 'quickToggle')->name('quick-toggle');
                Route::post('/{section}/upload',       'uploadImage')->name('upload');
                Route::post('/{section}/duplicate',    'duplicate')->name('duplicate');
                Route::delete('/{section}',            'destroy')->name('destroy');
            });

        /* ─── مجله ─── */
        Route::prefix('blog-sections')
            ->name('blog-sections.')
            ->controller(HomePageSectionController::class)
            ->group(function () {
                Route::get('/',         'index')->name('index');
                Route::post('/',        'store')->name('store');
                Route::post('/reorder', 'reorder')->name('reorder');

                Route::patch('/{section}',             'update')->name('update');
                Route::post('/{section}/quick-toggle', 'quickToggle')->name('quick-toggle');
                Route::post('/{section}/upload',       'uploadImage')->name('upload');
                Route::post('/{section}/duplicate',    'duplicate')->name('duplicate');
                Route::delete('/{section}',            'destroy')->name('destroy');
            });
    });

});