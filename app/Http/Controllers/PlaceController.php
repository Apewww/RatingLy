<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Services\PlaceFilterService;
use App\Services\RatingCalculationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function __construct(
        private readonly PlaceFilterService $placeFilterService,
        private readonly RatingCalculationService $ratingCalculationService
    ) {}

    public function home(): View
    {
        return view('home', $this->placeFilterService->buildHomeData());
    }

    public function index(Request $request): View
    {
        return view('places.index', $this->placeFilterService->buildCatalogData($request));
    }

    public function show(Place $place): View
    {
        $place->load('category');
        $summary = $this->ratingCalculationService->summarizePlaceScores($place);
        $reviews = $this->ratingCalculationService->listPlaceReviews($place, [], auth()->id());
        $place->setRelation('reviews', $reviews);

        return view('places.show', [
            'place' => $place,
            'totalReviews' => $summary['total_reviews'],
            'verifiedCount' => $summary['verified_count'],
            'verifiedPercentage' => $summary['verified_pct'],
            'criteriaAverages' => $summary['criteria'],
            'ratingDistribution' => array_fill_keys([5, 4, 3, 2, 1], 0),
            'isBookmarked' => auth()->check() && auth()->user()->bookmarks()->where('place_id', $place->id)->exists(),
        ]);
    }
}
