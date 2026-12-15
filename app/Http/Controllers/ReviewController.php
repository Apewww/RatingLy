<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Http\Requests\UploadReceiptRequest;
use App\Models\Place;
use App\Models\Review;
use App\Services\RatingCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(
        protected RatingCalculationService $ratingService
    ) {}

    public function index(Request $request, Place $place): View
    {
        $place->load('category');
        $activeStatus = (string) $request->query('status', 'all');
        $activeSort = (string) $request->query('sort', 'latest');
        $reviews = $this->ratingService->listPlaceReviews(
            $place,
            ['status' => $activeStatus, 'sort' => $activeSort],
            auth()->id()
        );
        $summary = $this->ratingService->summarizePlaceScores($place);

        return view('reviews.index', compact('place', 'reviews', 'summary', 'activeStatus', 'activeSort'));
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
        $wasVerified = $review->isVerified();
        $updated = $this->ratingService->updateReview($review, $request->validated());
        $message = $wasVerified
            ? 'Ulasan diperbarui dan status verifikasi direset untuk tinjauan ulang Admin.'
            : 'Ulasan berhasil diperbarui dan skor tempat dihitung ulang.';

        return redirect()->route('places.reviews.index', $updated->place_id)->with('success', $message);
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
