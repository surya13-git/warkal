<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{menu:slug}', [MenuController::class, 'show'])->name('menu.show');
Route::get('/galeri', GalleryController::class)->name('gallery');
Route::get('/info', InfoController::class)->name('info');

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
    });
});
