<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\View\View;

class PlaceDetailController extends Controller
{
    public function show(Place $place): View
    {
        $place->load([
            'category',
            'reviews' => fn ($query) => $query->latest(),
            'reviews.user',
            'reviews.criteriaScore',
            'reviews.media',
            'reviews.upvotes',
        ]);

        $totalReviews = $place->reviews->count();
        $verifiedCount = $place->reviews->where('status', 'verified')->count();
        $verifiedPercentage = $totalReviews > 0
            ? (int) round(($verifiedCount / $totalReviews) * 100)
            : 0;
        $criteriaAverages = $this->calculateCriteriaAverages($place);
        $isBookmarked = auth()->check()
            && auth()->user()->bookmarks()->where('place_id', $place->id)->exists();

        return view('places.show', compact(
            'place',
            'totalReviews',
            'verifiedPercentage',
            'criteriaAverages',
            'isBookmarked'
        ));
    }

    private function calculateCriteriaAverages(Place $place): array
    {
        return [
            'taste' => round($place->reviews->avg('criteriaScore.taste_score') ?? 0, 1),
            'ambience' => round($place->reviews->avg('criteriaScore.ambience_score') ?? 0, 1),
            'wifi_socket' => round($place->reviews->avg('criteriaScore.wifi_socket_score') ?? 0, 1),
            'price_value' => round($place->reviews->avg('criteriaScore.price_value_score') ?? 0, 1),
        ];
    }
}