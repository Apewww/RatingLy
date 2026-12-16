<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\PlaceController as AdminPlaceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Member\BookmarkController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\ReviewInteractionController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\PlaceDetailController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// ==== Publik & Beranda (Orang 5, 2, 3) ====
Route::get('/', [PlaceController::class, 'home'])->name('home');
Route::get('/places', [PlaceController::class, 'index'])->name('places.index');
Route::get('/places/filter', [PlaceController::class, 'index'])->name('places.filter');
Route::get('/places/{place}', [PlaceDetailController::class, 'show'])->name('places.show');

// ==== Modul 1: Autentikasi (Orang 5) ====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

if (app()->environment(['local', 'development'])) {
    Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('quick-login');
}
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==== Modul 1 & 5 Member: Profil & Interaksi Sosial (Orang 5) ====
Route::middleware(['auth', 'role:member,admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/places/{place}/bookmark', [BookmarkController::class, 'toggle'])->name('places.bookmark');
    Route::post('/reviews/{review}/upvote', [ReviewInteractionController::class, 'toggleUpvote'])->name('reviews.upvote');
    Route::post('/reviews/{review}/report', [ReviewInteractionController::class, 'report'])->name('reviews.report');
});

// ==== Modul 4: Review Multi-Kriteria & Pembobotan Struk (Orang 1) ====
Route::get('/places/{place}/reviews', [ReviewController::class, 'index'])->name('places.reviews.index');

Route::middleware('auth')->group(function () {
    Route::get('/places/{place}/reviews/create', [ReviewController::class, 'create'])->name('places.reviews.create');
    Route::post('/places/{place}/reviews', [ReviewController::class, 'store'])->name('places.reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/reviews/{review}/receipt', [ReviewController::class, 'showReceipt'])->name('reviews.receipt');
    Route::post('/reviews/{review}/receipt', [ReviewController::class, 'uploadReceipt'])->name('reviews.receipt.store');
});

// ==== Modul 2 & 5 Admin: Manajemen Tempat & Moderasi (Orang 3 & Orang 4) ====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('places', AdminPlaceController::class)->except(['show']);

    Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
    Route::get('/moderation/{review}', [ModerationController::class, 'show'])->withTrashed()->name('moderation.show');
    Route::post('/moderation/{review}/approve', [ModerationController::class, 'approve'])->name('moderation.approve');
    Route::post('/moderation/{review}/reject', [ModerationController::class, 'reject'])->name('moderation.reject');

    Route::get('/reviews', [ModerationController::class, 'reviews'])->name('reviews.index');
    Route::post('/reviews/{review}/takedown', [ModerationController::class, 'takeDown'])->name('reviews.takedown');
    Route::post('/reviews/{review}/restore', [ModerationController::class, 'restore'])->withTrashed()->name('reviews.restore');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/{report}/dismiss', [ReportController::class, 'dismiss'])->name('reports.dismiss');
});
