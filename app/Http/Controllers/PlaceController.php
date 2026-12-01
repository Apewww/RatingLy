<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Place::with('category');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->input('category'));
            });
        }

        $places = $query->orderByDesc('avg_total_score')->paginate(9)->withQueryString();
        $categories = Category::all();

        return view('places.index', compact('places', 'categories'));
    }

    public function show(Place $place): View
    {
        $place->load([
            'category',
            'reviews' => function ($query) {
                $query->latest();
            },
            'reviews.user',
            'reviews.criteriaScore',
            'reviews.media',
            'reviews.upvotes',
        ]);

        $totalReviews = $place->reviews->count();
        $verifiedCount = $place->reviews->where('status', 'verified')->count();
        $verifiedPercentage = $totalReviews > 0 ? round(($verifiedCount / $totalReviews) * 100) : 0;

        $criteriaAverages = [
            'taste'       => round($place->reviews->avg('criteriaScore.taste_score') ?? 0, 1),
            'ambience'    => round($place->reviews->avg('criteriaScore.ambience_score') ?? 0, 1),
            'wifi_socket' => round($place->reviews->avg('criteriaScore.wifi_socket_score') ?? 0, 1),
            'price_value' => round($place->reviews->avg('criteriaScore.price_value_score') ?? 0, 1),
        ];

        $ratingDistribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $place->reviews->filter(function ($review) use ($star) {
                return (int) round($review->overall_rating) === $star;
            })->count();

            $ratingDistribution[$star] = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
        }

        $isBookmarked = auth()->check()
            ? auth()->user()->bookmarks()->where('place_id', $place->id)->exists()
            : false;

        return view('places.show', compact(
            'place',
            'totalReviews',
            'verifiedPercentage',
            'criteriaAverages',
            'ratingDistribution',
            'isBookmarked'
        ));
    }

    public function bookmark(Place $place): RedirectResponse
    {
        abort_unless(auth()->check(), 401);

        $bookmark = auth()->user()->bookmarks()
            ->where('place_id', $place->id);

        if ($bookmark->exists()) {
            $bookmark->delete();
        } else {
            auth()->user()->bookmarks()->create(['place_id' => $place->id]);
        }

        return back();
    }
}