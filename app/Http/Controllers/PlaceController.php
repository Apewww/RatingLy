<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use App\Models\Review;
use App\Services\PlaceFilterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function __construct(
        private readonly PlaceFilterService $placeFilterService
    ) {}

    public function home(): View
    {
        $categories = Category::withCount('places')->get();
        $popularPlaces = $this->enrichPlaces(
            Place::with(['category', 'reviews.criteriaScore'])->orderByDesc('avg_rating')->take(6)->get()
        );
        $recentVerifiedReviews = Review::with(['user', 'place'])->verified()->latest()->take(3)->get();
        $areas = Place::query()->selectRaw('city, count(*) as count')->groupBy('city')->orderByDesc('count')->get();

        $totalReviews = Review::whereIn('status', ['verified', 'unverified'])->count();
        $verifiedCount = Review::verified()->count();
        $totals = [
            'totalPlaces' => Place::count(),
            'totalReviews' => $totalReviews,
            'verifiedCount' => $verifiedCount,
            'verifiedPct' => $totalReviews > 0 ? (int) round(($verifiedCount / $totalReviews) * 100) : 0,
        ];

        $bookmarkedIds = Auth::check() ? Auth::user()->bookmarks()->pluck('place_id')->toArray() : [];

        return view('home', compact('categories', 'popularPlaces', 'recentVerifiedReviews', 'areas', 'totals', 'bookmarkedIds'));
    }

    public function index(Request $request): View
    {
        $categories = Category::withCount('places')->get();
        $allPlaces = $this->enrichPlaces(Place::with(['category', 'reviews.criteriaScore'])->get());
        $areas = $allPlaces->pluck('city')->filter()->unique()->values();
        $priceRanges = $allPlaces->pluck('price_range')->filter()->unique()->values();

        $filters = $request->only(['q', 'area', 'category', 'price_range', 'min_wifi', 'min_taste', 'min_ambience', 'min_score', 'only_verified']);
        $sort = (string) $request->input('sort', 'score_desc');
        $displayMode = (string) $request->input('view', 'grid');

        $filtered = $this->placeFilterService->filterCollection($allPlaces, $filters);
        $sorted = $this->placeFilterService->sortCollection($filtered, $sort)->values();

        $perPage = 12;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $places = new LengthAwarePaginator(
            $sorted->slice(($currentPage - 1) * $perPage, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $bookmarkedIds = Auth::check() ? Auth::user()->bookmarks()->pluck('place_id')->toArray() : [];
        $totalPlacesCount = $allPlaces->count();

        return view('places.index', compact(
            'places',
            'categories',
            'areas',
            'priceRanges',
            'bookmarkedIds',
            'displayMode',
            'totalPlacesCount'
        ));
    }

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
        $verifiedPercentage = $totalReviews > 0 ? round(($verifiedCount / $totalReviews) * 100) : 0;

        $criteriaAverages = [
            'taste' => round($place->reviews->avg('criteriaScore.taste_score') ?? 0, 1),
            'ambience' => round($place->reviews->avg('criteriaScore.ambience_score') ?? 0, 1),
            'wifi_socket' => round($place->reviews->avg('criteriaScore.wifi_socket_score') ?? 0, 1),
            'price_value' => round($place->reviews->avg('criteriaScore.price_value_score') ?? 0, 1),
        ];

        $ratingDistribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $place->reviews->filter(fn ($review) => (int) round($review->overall_rating) === $star)->count();
            $ratingDistribution[$star] = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
        }

        $isBookmarked = auth()->check()
            ? auth()->user()->bookmarks()->where('place_id', $place->id)->exists()
            : false;

        return view('places.show', compact(
            'place',
            'totalReviews',
            'verifiedCount',
            'verifiedPercentage',
            'criteriaAverages',
            'ratingDistribution',
            'isBookmarked'
        ));
    }

    public function bookmark(Place $place): RedirectResponse
    {
        abort_unless(auth()->check(), 401);

        $bookmark = auth()->user()->bookmarks()->where('place_id', $place->id);
        if ($bookmark->exists()) {
            $bookmark->delete();
        } else {
            auth()->user()->bookmarks()->create(['place_id' => $place->id]);
        }

        return back();
    }

    private function enrichPlaces(Collection $places): Collection
    {
        return $places->map(function (Place $place) {
            $activeReviews = $place->reviews->whereIn('status', ['verified', 'unverified']);
            $verifiedCount = $activeReviews->where('status', 'verified')->count();
            $activeCount = $activeReviews->count();

            $place->setAttribute('avg_total_score', (float) ($place->avg_rating ?: $place->avg_total_score ?: 0));
            $place->setAttribute('avg_taste_score', round((float) ($activeReviews->avg('criteriaScore.taste_score') ?? 0), 1));
            $place->setAttribute('avg_ambience_score', round((float) ($activeReviews->avg('criteriaScore.ambience_score') ?? 0), 1));
            $place->setAttribute('avg_wifi_socket_score', round((float) ($activeReviews->avg('criteriaScore.wifi_socket_score') ?? 0), 1));
            $place->setAttribute('avg_price_value_score', round((float) ($activeReviews->avg('criteriaScore.price_value_score') ?? 0), 1));
            $place->setAttribute('verified_count', $verifiedCount);
            $place->setAttribute('verified_pct', $activeCount > 0 ? (int) round(($verifiedCount / $activeCount) * 100) : 0);

            return $place;
        });
    }
}
