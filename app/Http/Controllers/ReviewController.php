<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Http\Requests\UploadReceiptRequest;
use App\Models\Place;
use App\Models\Review;
use App\Services\RatingCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(
        protected RatingCalculationService $ratingService
    ) {}

    public function index(Place $place): View
    {
        $place->load('category');
        $reviews = $place->reviews()
            ->with(['user', 'criteriaScore', 'media'])
            ->withCount('upvotes')
            ->latest()
            ->get();

        return view('reviews.index', compact('place', 'reviews'));
    }

    public function create(Place $place): View
    {
        $place->load('category');

        return view('reviews.create', compact('place'));
    }

    public function store(StoreReviewRequest $request, Place $place): RedirectResponse
    {
        $review = $this->ratingService->createReview(
            $place,
            (int) $request->user()->id,
            $request->validated()
        );

        return redirect()->route('reviews.receipt', $review)
            ->with('success', 'Ulasan berhasil disimpan. Unggah foto struk untuk bobot 1.5x.');
    }

    public function edit(Review $review): View
    {
        abort_if($review->user_id !== auth()->id(), 403);
        $review->load(['place.category', 'criteriaScore', 'receipt', 'media']);

        return view('reviews.edit', compact('review'));
    }

    public function update(UpdateReviewRequest $request, Review $review): RedirectResponse
    {
        $this->ratingService->updateReview($review, $request->validated());

        return redirect()->route('places.reviews.index', $review->place_id)
            ->with('success', 'Ulasan berhasil diperbarui dan skor tempat dihitung ulang.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        abort_if($review->user_id !== auth()->id(), 403);
        $placeId = $review->place_id;
        $this->ratingService->deleteReview($review);

        return redirect()->route('places.reviews.index', $placeId)
            ->with('success', 'Ulasan berhasil dihapus.');
    }

    public function showReceipt(Review $review): View
    {
        abort_if($review->user_id !== auth()->id(), 403);
        $review->load(['place.category', 'receipt']);

        return view('reviews.receipt', compact('review'));
    }

    public function uploadReceipt(UploadReceiptRequest $request, Review $review): RedirectResponse
    {
        $this->ratingService->attachReceipt($review, $request->file('receipt'));

        return redirect()->route('places.reviews.index', $review->place_id)
            ->with('info', 'Bukti struk diunggah (Pending). Admin akan memverifikasi struk Anda.');
    }
}
