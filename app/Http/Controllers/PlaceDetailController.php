<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Services\RatingCalculationService;
use Illuminate\Http\Request;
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
        $fallbackOverall = (float) ($place->avg_rating ?: $place->avg_total_score ?: 0);

        return view('places.show', [
            'place' => $place,
            'reviews' => $reviews,
            'activeStatus' => $activeStatus,
            'activeSort' => $activeSort,
            'overallRating' => $summary['total_reviews'] > 0 ? $summary['overall'] : $fallbackOverall,
            'totalReviews' => $summary['total_reviews'],
            'verifiedCount' => $summary['verified_count'],
            'verifiedPercentage' => $summary['verified_pct'],
            'criteriaAverages' => $summary['criteria'],
            'isBookmarked' => auth()->check() && auth()->user()->bookmarks()->where('place_id', $place->id)->exists(),
        ]);
    }
}
