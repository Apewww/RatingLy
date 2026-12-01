<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\PlaceController as AdminPlaceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('places.index');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('quick-login');

// ==== Modul 2 & 3 (Katalog Febrian & Profil Detail Tempat Diden) ====
Route::get('/places', [PlaceController::class, 'index'])->name('places.index');
Route::get('/places/filter', [PlaceController::class, 'index'])->name('places.filter');
Route::get('/places/{place}', [PlaceController::class, 'show'])->name('places.show');
Route::post('/places/{place}/bookmark', [PlaceController::class, 'bookmark'])
    ->middleware('auth')
    ->name('places.bookmark');

// ==== Modul 4 (Orang 1: Review Multi-Kriteria & Pembobotan Struk) ====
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

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Data Tempat Kuliner (Diden / Modul 2)
    Route::resource('places', AdminPlaceController::class)->except(['show']);

    Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
    Route::get('/moderation/{review}', [ModerationController::class, 'show'])->name('moderation.show');
    Route::post('/moderation/{review}/approve', [ModerationController::class, 'approve'])->name('moderation.approve');
    Route::post('/moderation/{review}/reject', [ModerationController::class, 'reject'])->name('moderation.reject');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/{report}/dismiss', [ReportController::class, 'dismiss'])->name('reports.dismiss');
    Route::post('/reviews/{review}/takedown', [ModerationController::class, 'takeDown'])->name('reviews.takedown');
});
