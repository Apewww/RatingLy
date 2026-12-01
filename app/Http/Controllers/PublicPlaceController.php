<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicPlaceController extends Controller
{
    public function home()
    {
        $categories = Category::withCount('places')->get();
        $popularPlaces = Place::with('category')
            ->orderByDesc('avg_total_score')
            ->take(5)
            ->get();

        $bookmarkedIds = Auth::check()
            ? Auth::user()->bookmarks()->pluck('places.id')->toArray()
            : [];

        return view('home', compact('categories', 'popularPlaces', 'bookmarkedIds'));
    }

    public function explore(Request $request)
    {
        $categories = Category::withCount('places')->get();

        $query = Place::query()
            ->with(['category', 'reviews.multiCriteriaScore'])
            ->withCount('reviews');

        if ($request->filled('q')) {
            $keyword = $request->string('q')->toString();
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('address', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $categoryParam = $request->input('category');
            $query->whereHas('category', function ($q) use ($categoryParam) {
                if (is_array($categoryParam)) {
                    $q->whereIn('slug', $categoryParam);
                } else {
                    $q->where('slug', $categoryParam);
                }
            });
        }

        if ($request->filled('min_score')) {
            $query->where('avg_total_score', '>=', (float) $request->input('min_score'));
        }

        if ($request->filled('min_wifi')) {
            $minWifi = (float) $request->input('min_wifi');
            $query->whereHas('reviews.multiCriteriaScore', function ($q) use ($minWifi) {
                $q->where('wifi_socket_score', '>=', $minWifi);
            });
        }

        if ($request->filled('min_socket')) {
            $minSocket = (float) $request->input('min_socket');
            $query->whereHas('reviews.multiCriteriaScore', function ($q) use ($minSocket) {
                $q->where('wifi_socket_score', '>=', $minSocket);
            });
        }

        if ($request->filled('price_ranges') && is_array($request->input('price_ranges'))) {
            $query->whereIn('price_range', $request->input('price_ranges'));
        }

        $sort = $request->input('sort', 'weighted_score');
        if ($sort === 'most_reviewed') {
            $query->orderByDesc('reviews_count')->orderByDesc('avg_total_score');
        } elseif ($sort === 'newest') {
            $query->latest();
        } else {
            // Default: terurut skor agregat terbobot (avg_total_score)
            $query->orderByDesc('avg_total_score');
        }

        $places = $query->paginate(9)->withQueryString();

        $bookmarkedIds = Auth::check()
            ? Auth::user()->bookmarks()->pluck('places.id')->toArray()
            : [];

        return view('places.explore', compact('categories', 'places', 'bookmarkedIds'));
    }

    public function categories()
    {
        $categories = Category::withCount('places')->get();

        return view('categories.index', compact('categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function show(Place $place)
    {
        $place->load(['category']);

        $reviews = Review::where('place_id', $place->id)
            ->with(['user', 'multiCriteriaScore', 'media'])
            ->withCount('upvotes')
            ->latest()
            ->get();

        $upvotedReviewIds = Auth::check()
            ? Auth::user()->upvotes()->pluck('review_id')->toArray()
            : [];

        $isBookmarked = Auth::check()
            ? Auth::user()->bookmarks()->where('place_id', $place->id)->exists()
            : false;

        $avgTaste = round((float) ($reviews->pluck('multiCriteriaScore.taste_score')->filter()->avg() ?? 0), 1);
        $avgAmbience = round((float) ($reviews->pluck('multiCriteriaScore.ambience_score')->filter()->avg() ?? 0), 1);
        $avgWifiSocket = round((float) ($reviews->pluck('multiCriteriaScore.wifi_socket_score')->filter()->avg() ?? 0), 1);
        $avgPriceValue = round((float) ($reviews->pluck('multiCriteriaScore.price_value_score')->filter()->avg() ?? 0), 1);

        $totalReviews = $reviews->count();
        $verifiedCount = $reviews->where('verification_status', 'verified')->count();
        $verifiedPercentage = $totalReviews > 0 ? round(($verifiedCount / $totalReviews) * 100) : 0;

        return view('places.show', compact(
            'place',
            'reviews',
            'upvotedReviewIds',
            'isBookmarked',
            'avgTaste',
            'avgAmbience',
            'avgWifiSocket',
            'avgPriceValue',
            'verifiedPercentage'
        ));
    }
}