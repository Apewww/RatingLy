<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Member\BookmarkController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\ReviewInteractionController;
use App\Http\Controllers\PublicPlaceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik & Eksplorasi (Guest, Member, Admin)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicPlaceController::class, 'home'])->name('home');
Route::get('/explore', [PublicPlaceController::class, 'explore'])->name('explore');
Route::get('/categories', [PublicPlaceController::class, 'categories'])->name('categories.index');
Route::get('/about', [PublicPlaceController::class, 'about'])->name('about');
Route::get('/places/{place:slug}', [PublicPlaceController::class, 'show'])->name('places.show');

/*
|--------------------------------------------------------------------------
| Autentikasi (Modul 1)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('quick-login');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Fitur Member (Modul 1 & Modul 5 Member)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:member,admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/places/{place}/bookmark', [BookmarkController::class, 'toggle'])->name('places.bookmark.toggle');

    Route::post('/reviews/{review}/upvote', [ReviewInteractionController::class, 'toggleUpvote'])->name('reviews.upvote');
    Route::post('/reviews/{review}/report', [ReviewInteractionController::class, 'report'])->name('reviews.report');
});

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