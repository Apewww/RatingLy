<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use App\Services\PlaceFilterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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
        $popularPlaces = Place::with('category')
            ->orderByDesc('avg_rating')
            ->take(5)
            ->get();

        $bookmarkedIds = Auth::check()
            ? Auth::user()->bookmarks()->pluck('place_id')->toArray()
            : [];

        return view('home', compact('categories', 'popularPlaces', 'bookmarkedIds'));
    }

    public function index(Request $request): View
    {
        $categories = [
            (object) ['id' => 1, 'name' => 'Kafe', 'slug' => 'kafe'],
            (object) ['id' => 2, 'name' => 'Resto', 'slug' => 'resto'],
            (object) ['id' => 3, 'name' => 'WFC', 'slug' => 'wfc'],
            (object) ['id' => 4, 'name' => 'Kaki Lima', 'slug' => 'kaki-lima'],
        ];

        $priceRanges = ['15k-40k', '25k-50k', '50k-100k', '100k+'];

        $dummyPlaces = collect([
            (object) [
                'id' => 1,
                'name' => 'Titik Temu Coffee',
                'address' => 'Jl. Jenderal Amir Machmud No. 120, Cimahi',
                'category_id' => 1,
                'category' => (object) ['id' => 1, 'name' => 'Kafe', 'slug' => 'kafe'],
                'price_range' => '25k-50k',
                'avg_total_score' => 4.75,
                'avg_taste_score' => 4.6,
                'avg_ambience_score' => 4.8,
                'avg_wifi_socket_score' => 4.9,
                'avg_price_value_score' => 4.7,
                'cover_image' => null,
                'created_at' => '2026-11-10',
            ],
            (object) [
                'id' => 2,
                'name' => 'Ruang Teduh WFC',
                'address' => 'Jl. Kolonel Masturi No. 45, Cimahi',
                'category_id' => 3,
                'category' => (object) ['id' => 3, 'name' => 'WFC', 'slug' => 'wfc'],
                'price_range' => '25k-50k',
                'avg_total_score' => 4.50,
                'avg_taste_score' => 4.2,
                'avg_ambience_score' => 4.6,
                'avg_wifi_socket_score' => 4.8,
                'avg_price_value_score' => 4.4,
                'cover_image' => null,
                'created_at' => '2026-11-12',
            ],
            (object) [
                'id' => 3,
                'name' => 'Sae Rasa Resto',
                'address' => 'Jl. Raya Cibabat No. 88, Cimahi',
                'category_id' => 2,
                'category' => (object) ['id' => 2, 'name' => 'Resto', 'slug' => 'resto'],
                'price_range' => '50k-100k',
                'avg_total_score' => 4.30,
                'avg_taste_score' => 4.7,
                'avg_ambience_score' => 4.4,
                'avg_wifi_socket_score' => 3.5,
                'avg_price_value_score' => 4.6,
                'cover_image' => null,
                'created_at' => '2026-11-15',
            ],
            (object) [
                'id' => 4,
                'name' => 'Warung Kopi & Nasi Kaki Lima',
                'address' => 'Jl. Cihanjuang No. 19, Cimahi',
                'category_id' => 4,
                'category' => (object) ['id' => 4, 'name' => 'Kaki Lima', 'slug' => 'kaki-lima'],
                'price_range' => '15k-40k',
                'avg_total_score' => 4.10,
                'avg_taste_score' => 4.4,
                'avg_ambience_score' => 3.8,
                'avg_wifi_socket_score' => 2.5,
                'avg_price_value_score' => 4.8,
                'cover_image' => null,
                'created_at' => '2026-11-18',
            ],
        ]);

        $filters = $request->only([
            'q',
            'category',
            'price_range',
            'min_wifi',
            'min_score',
        ]);

        $sort = (string) $request->input('sort', 'score_desc');

        $filtered = $this->placeFilterService->filterCollection($dummyPlaces, $filters);
        $sorted = $this->placeFilterService->sortCollection($filtered, $sort)->values();

        $perPage = 6;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $items = $sorted->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $places = new LengthAwarePaginator(
            $items,
            $sorted->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('places.index', [
            'places' => $places,
            'categories' => collect($categories),
            'priceRanges' => $priceRanges,
        ]);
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
            'taste' => round($place->reviews->avg('criteriaScore.taste_score') ?? 0, 1),
            'ambience' => round($place->reviews->avg('criteriaScore.ambience_score') ?? 0, 1),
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
