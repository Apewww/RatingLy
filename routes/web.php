<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PublicPlaceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Tampilan Publik & Member (Mode UI / Tanpa Query DB)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicPlaceController::class, 'home'])->name('home');
Route::get('/explore', [PublicPlaceController::class, 'explore'])->name('explore');
Route::get('/categories', [PublicPlaceController::class, 'categories'])->name('categories.index');
Route::get('/about', [PublicPlaceController::class, 'about'])->name('about');
Route::get('/places/{slug}', [PublicPlaceController::class, 'show'])->name('places.show');

Route::get('/profile', [PublicPlaceController::class, 'profile'])->name('profile.index');
Route::get('/bookmarks', [PublicPlaceController::class, 'bookmarks'])->name('bookmarks.index');

/*
|--------------------------------------------------------------------------
| Autentikasi (Modul 1)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('quick-login');

/*
|--------------------------------------------------------------------------
| Admin & Moderasi (Sudah Ada)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
    Route::get('/moderation/{review}', [ModerationController::class, 'show'])->name('moderation.show');
    Route::post('/moderation/{review}/approve', [ModerationController::class, 'approve'])->name('moderation.approve');
    Route::post('/moderation/{review}/reject', [ModerationController::class, 'reject'])->name('moderation.reject');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/{report}/dismiss', [ReportController::class, 'dismiss'])->name('reports.dismiss');
    Route::post('/reviews/{review}/takedown', [ModerationController::class, 'takeDown'])->name('reviews.takedown');
});