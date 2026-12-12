<?php

use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChangePasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OpeningHourController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GalleryController as PublicGalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\MenuController as PublicMenuController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

Route::get('/', HomeController::class)->name('home');
Route::get('/menu', [PublicMenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{menu:slug}', [PublicMenuController::class, 'show'])->name('menu.show');
Route::get('/galeri', PublicGalleryController::class)->name('gallery');
Route::get('/info', InfoController::class)->name('info');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{menu}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{menu}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{menu}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/selesai', [CheckoutController::class, 'success'])->name('checkout.success');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');

        Route::get('lupa-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('lupa-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

        Route::get('atur-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('atur-password', [NewPasswordController::class, 'store'])->name('password.store');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        Route::resource('kategori', CategoryController::class)
            ->except(['show'])
            ->parameters(['kategori' => 'category'])
            ->names('categories');

        Route::resource('menu', MenuController::class)
            ->except(['show'])
            ->parameters(['menu' => 'menu'])
            ->names('menus');

        Route::resource('galeri', GalleryController::class)
            ->except(['show'])
            ->parameters(['galeri' => 'gallery'])
            ->names('galleries');

        Route::get('pengaturan', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('pengaturan', [SiteSettingController::class, 'update'])->name('settings.update');

        Route::get('jam-buka', [OpeningHourController::class, 'edit'])->name('hours.edit');
        Route::put('jam-buka', [OpeningHourController::class, 'update'])->name('hours.update');

        Route::resource('akun', AdminAccountController::class)
            ->except(['show', 'destroy'])
            ->parameters(['akun' => 'account'])
            ->names('accounts');

        Route::get('akun-saya', [ChangePasswordController::class, 'edit'])->name('account.edit');
        Route::put('akun-saya', [ChangePasswordController::class, 'update'])->name('account.update');
    });
});
