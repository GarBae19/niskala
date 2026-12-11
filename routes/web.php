<?php

use App\Http\Controllers\Cust\DashboardCustController;
use App\Http\Controllers\Cust\ProductCustController;
use App\Http\Controllers\Cust\PesananCustController;
use App\Http\Controllers\Cust\TamuCustController;
use App\Http\Controllers\Cust\WishlistCustController;
use App\Http\Controllers\Cust\ProfilCustController;

use App\Http\Controllers\Admin\PaymentIssueAdminController;
use App\Http\Controllers\Admin\PesananAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\VoucherAdminController;
use App\Http\Controllers\Admin\DashboardAdminController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Cust\NotificationCustController;




use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

// Hanya bisa diakses jika BELUM login
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])
        ->middleware('throttle:5,1')->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Customer
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard/{id}/dashboardCust', [DashboardCustController::class, 'dashboardCust'])
        ->name('dashboardCust');

    Route::get('/products', [ProductCustController::class, 'index'])->name('ProductCustIndex');
    Route::get('/products/{id}', [ProductCustController::class, 'show'])->name('ProductCustShow');
    Route::get('/orders', [PesananCustController::class, 'index'])->name('PesananCustIndex');

    // Route::get('/tamplate/{id}/render', [ProductCustController::class, 'render'])
    //     ->name('tamplate.render');

    Route::get('/products/{id}/customize/{pesananId?}', [PesananCustController::class, 'create'])->name('PesananCustCreate');
    Route::post('/products/{id}/customize/{pesananId?}', [PesananCustController::class, 'store'])->name('PesananCustStore');
    // TAMBAHKAN DI SINI
    Route::post('/products/{id}/preview-render', [PesananCustController::class, 'previewRender'])
        ->middleware('throttle:preview-render')->name('PesananCustPreviewRender');
    Route::get('/products/{id}/demo', [ProductCustController::class, 'demo'])
        ->middleware('throttle:60,1')
        ->name('ProductCustDemo');

    Route::get('/pesanan/{id}/preview', [PesananCustController::class, 'preview'])->name('PesananCustPreview');
    // Route::get('/pesanan/{id}/render', [PesananCustController::class, 'renderFinal'])->name('PesananCustRender');
    Route::get('/pesanan/{id}/render', [PesananCustController::class, 'renderOwner'])
        ->name('PesananCustRender');
    Route::post('/pesanan/{id}/pay', [PesananCustController::class, 'pay'])->name('PesananCustPay');

    Route::delete('/pesanan/{id}', [PesananCustController::class, 'cancel'])->name('PesananCustDelete');

    Route::get('/pesanan/{id}/tamu', [TamuCustController::class, 'index'])->name('TamuCustIndex');
    Route::post('/pesanan/{id}/tamu', [TamuCustController::class, 'store'])->name('TamuCustStore');
    Route::delete('/pesanan/{id}/tamu/{tamuId}', [TamuCustController::class, 'destroy'])->name('TamuCustDestroy');

    Route::post('/pesanan/{id}/voucher', [PesananCustController::class, 'applyVoucher'])->name('PesananCustVoucherApply');
    Route::delete('/pesanan/{id}/voucher', [PesananCustController::class, 'removeVoucher'])->name('PesananCustVoucherRemove');

    Route::get('/wishlist', [WishlistCustController::class, 'index'])->name('WishlistCustIndex');
    Route::post('/wishlist/{id}', [WishlistCustController::class, 'toggle'])->name('WishlistCustToggle');

    Route::get('/profil', [ProfilCustController::class, 'edit'])->name('ProfilCustEdit');
    Route::put('/profil', [ProfilCustController::class, 'update'])->name('ProfilCustUpdate');
    Route::put('/profil/password', [ProfilCustController::class, 'updatePassword'])->name('ProfilCustPassword');

    Route::get('/notifications', [NotificationCustController::class, 'index'])->name('NotifCustIndex');
    Route::post('/notifications/read-all', [NotificationCustController::class, 'readAll'])->name('NotifCustReadAll');
    Route::post('/notifications/{id}/read', [NotificationCustController::class, 'read'])->name('NotifCustRead');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');

        Route::resource('products', ProductAdminController::class)->except('show');
        Route::get('products/{product}/preview', [ProductAdminController::class, 'preview'])->name('products.preview');
        Route::get('products/{product}/render', [ProductAdminController::class, 'render'])->name('products.render');

        Route::resource('vouchers', VoucherAdminController::class)->except('show');
        Route::resource('users', UserAdminController::class)->only(['index', 'edit', 'update', 'destroy']);

        Route::get('pesanans', [PesananAdminController::class, 'index'])->name('pesanans.index');
        Route::get('pesanans/{pesanan}', [PesananAdminController::class, 'show'])->name('pesanans.show');
        Route::post('pesanans/{pesanan}/sync', [PesananAdminController::class, 'sync'])->name('pesanans.sync');
        Route::post('pesanans/{pesanan}/confirm', [PesananAdminController::class, 'confirm'])->name('pesanans.confirm');

        Route::get('issues', [PaymentIssueAdminController::class, 'index'])->name('issues.index');
        Route::patch('issues/{issue}/resolve', [PaymentIssueAdminController::class, 'resolve'])->name('issues.resolve');
        Route::patch('issues/{issue}/reopen', [PaymentIssueAdminController::class, 'reopen'])->name('issues.reopen');
    });

// Logout (berlaku untuk semua user yang sudah login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});

Route::post('/midtrans/notification', [PesananCustController::class, 'notification'])
    ->name('midtrans.notification');

/*
|--------------------------------------------------------------------------
| Publik (diakses tamu tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/u/{token}/wishes', [PesananCustController::class, 'wishesIndex'])->name('PesananCustWishesIndex');
Route::post('/u/{token}/wishes', [PesananCustController::class, 'wishesStore'])
    ->middleware('throttle:wishes')->name('PesananCustWishesStore');
Route::get('/u/{token}/{tamuSlug?}', [PesananCustController::class, 'renderFinal'])
    ->name('PesananCustPublicRender');
