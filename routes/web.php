<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('quick-login');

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

// ==== Modul 4 (Preview Views Sementara - Orang 1) ====
Route::prefix('preview/modul-4')->name('preview.modul4.')->group(function () {
    $fallbackPlace = function (): Place {
        $place = new Place([
            'id' => 1,
            'name' => 'Kopi Selasar Cimahi',
            'slug' => 'kopi-selasar-cimahi',
            'address' => 'Jl. Gandawijaya No. 88, Cimahi Tengah, Kota Cimahi',
            'city' => 'Cimahi',
            'avg_rating' => 4.65,
            'total_reviews' => 2,
        ]);
        $place->setRelation('category', new Category(['name' => 'Coffee Shop & Cafe']));

        return $place;
    };

    $fallbackReview = function () use ($fallbackPlace): Review {
        $review = new Review([
            'id' => 1,
            'user_id' => 2,
            'place_id' => 1,
            'content' => 'Tempatnya nyaman buat nugas dan WFA. Kopinya pas, Wi-Fi stabil 40 Mbps, dan colokan ada di tiap meja.',
            'overall_rating' => 4.5,
            'status' => 'pending',
        ]);
        $review->setRelation('user', new User(['id' => 2, 'name' => 'Budi Santoso']));
        $review->setRelation('place', $fallbackPlace());
        $review->setRelation('criteriaScore', new MultiCriteriaScore([
            'taste_score' => 4.8,
            'ambience_score' => 4.5,
            'wifi_socket_score' => 4.2,
            'price_value_score' => 4.5,
        ]));
        $review->setRelation('media', collect());

        return $review;
    };

    Route::get('/create', function () use ($fallbackPlace) {
        $place = Place::with('category')->first() ?? $fallbackPlace();

        return view('reviews.create', compact('place'));
    })->name('create');

    Route::get('/edit', function () use ($fallbackReview) {
        $review = Review::with(['place.category', 'criteriaScore', 'receipt', 'media'])->first()
            ?? $fallbackReview();

        return view('reviews.edit', compact('review'));
    })->name('edit');

    Route::get('/receipt', function () use ($fallbackReview) {
        $review = Review::with(['place.category', 'receipt'])->first()
            ?? $fallbackReview();

        return view('reviews.receipt', compact('review'));
    })->name('receipt');

    Route::get('/list', function () use ($fallbackPlace, $fallbackReview) {
        $place = Place::with('category')->first() ?? $fallbackPlace();
        $reviews = Review::with(['user', 'criteriaScore', 'media'])
            ->withCount('upvotes')
            ->latest()
            ->get();

        if ($reviews->isEmpty()) {
            $verified = $fallbackReview();
            $verified->status = 'verified';
            $reviews = collect([$verified, $fallbackReview()]);
        }

        return Blade::render(
            '@extends("layouts.app") @section("title", "Preview Review List") @section("content") <div class="max-w-4xl mx-auto"><x-review-list :reviews="$reviews" :place="$place" /></div> @endsection',
            compact('reviews', 'place')
        );
    })->name('list');
});
