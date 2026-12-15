<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Services\RatingCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PlaceDetailController extends Controller
{
    public function __construct(
        private readonly RatingCalculationService $ratingService
    ) {}

    public function show(Request $request, Place $place): View
    {
        $place->load('category');
        $activeStatus = (string) $request->query('status', 'all');
        $activeSort = (string) $request->query('sort', 'latest');

        $summary = $this->ratingService->summarizePlaceScores($place);
        $reviews = $this->ratingService->listPlaceReviews(
            $place,
            ['status' => $activeStatus, 'sort' => $activeSort],
            auth()->id()
        );
        $activeReviews = $place->reviews()->whereIn('status', ['verified', 'unverified'])->get();

        return view('places.show', [
            'place' => $place,
            'reviews' => $reviews,
            'activeStatus' => $activeStatus,
            'activeSort' => $activeSort,
            'totalReviews' => $summary['total_reviews'],
            'verifiedCount' => $summary['verified_count'],
            'verifiedPercentage' => $summary['verified_pct'],
            'criteriaAverages' => $summary['criteria'],
            'ratingDistribution' => $this->computeDistribution($activeReviews, $summary['total_reviews']),
            'isBookmarked' => auth()->check() && auth()->user()->bookmarks()->where('place_id', $place->id)->exists(),
        ]);
    }

    private function computeDistribution(Collection $activeReviews, int $totalReviews): array
    {
        $distribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $activeReviews->filter(fn ($review): bool => (int) round($review->overall_rating) === $star)->count();
            $distribution[$star] = $totalReviews > 0 ? (int) round(($count / $totalReviews) * 100) : 0;
        }

        return $distribution;
    }
}
