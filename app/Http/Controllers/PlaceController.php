<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function index(Request $request): View
    {
        $categories = DB::table('categories')
            ->select('id', 'name', 'slug')
            ->orderBy('id')
            ->get();

        $areas = ['Semua Area', 'Cimahi', 'Dago', 'Braga', 'Ciumbuleuit', 'Riau', 'Buah Batu', 'Dipatiukur'];

        $allFacilities = [
            'Wi-Fi Cepat',
            'Banyak Stopkontak',
            'Ruang AC',
            'Area Outdoor',
            'Mushola',
            'Parkir Luas',
        ];

        $q = trim((string) $request->input('q', ''));
        $area = trim((string) $request->input('area', 'Semua Area'));
        $selectedCategories = $this->normalizeStringArray($request->input('categories', []));
        $minWifi = (float) $request->input('min_wifi', 0);
        $minTaste = (float) $request->input('min_taste', 0);
        $minAmbience = (float) $request->input('min_ambience', 0);
        $priceTier = trim((string) $request->input('price_tier', 'all'));
        $selectedFacilities = $this->normalizeStringArray($request->input('facilities', []));
        $onlyVerified50 = $request->boolean('only_verified_50');
        $sort = trim((string) $request->input('sort', 'rating'));
        $displayMode = trim((string) $request->input('view', 'grid'));

        $rawPlaces = DB::table('places')
            ->join('categories', 'places.category_id', '=', 'categories.id')
            ->select(
                'places.*',
                'categories.name as category_name',
                'categories.slug as category_slug'
            )
            ->orderBy('places.id')
            ->get();

        $totalPlacesCount = $rawPlaces->count();
        $scoreStatsByPlace = $this->getPlaceScoreStats($rawPlaces->pluck('id'));
        $mediaByPlace = $this->getPlaceMediaPreview($rawPlaces->pluck('id'));

        $enrichedPlaces = $rawPlaces->map(function ($place) use ($scoreStatsByPlace, $mediaByPlace) {
            return $this->hydratePlaceRecord($place, $scoreStatsByPlace->get($place->id), $mediaByPlace->get($place->id));
        });

        $filtered = $enrichedPlaces->filter(function ($place) use ($q, $area, $selectedCategories, $minWifi, $minTaste, $minAmbience, $priceTier, $selectedFacilities, $onlyVerified50) {
            if ($q !== '') {
                $needle = mb_strtolower($q);
                $haystack = mb_strtolower(
                    ($place->name ?? '') . ' ' .
                    ($place->address ?? '') . ' ' .
                    ($place->city ?? '') . ' ' .
                    ($place->description ?? '') . ' ' .
                    ($place->category_name ?? '')
                );
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($area !== '' && $area !== 'Semua Area') {
                $areaNeedle = mb_strtolower($area);
                $inCity = str_contains(mb_strtolower((string) ($place->city ?? '')), $areaNeedle);
                $inAddress = str_contains(mb_strtolower((string) ($place->address ?? '')), $areaNeedle);
                if (!$inCity && !$inAddress) {
                    return false;
                }
            }

            if (count($selectedCategories) > 0) {
                $catName = (string) ($place->category_name ?? '');
                $catSlug = (string) ($place->category_slug ?? '');
                if (!in_array($catName, $selectedCategories, true) && !in_array($catSlug, $selectedCategories, true)) {
                    return false;
                }
            }

            if ($minWifi > 0 && (float) $place->wifi_score < $minWifi) {
                return false;
            }
            if ($minTaste > 0 && (float) $place->taste_score < $minTaste) {
                return false;
            }
            if ($minAmbience > 0 && (float) $place->ambience_score < $minAmbience) {
                return false;
            }

            if ($priceTier !== '' && $priceTier !== 'all') {
                if (($place->price_tier ?? 'mid') !== $priceTier) {
                    return false;
                }
            }

            if (count($selectedFacilities) > 0) {
                $placeFacilities = (array) ($place->facilities ?? []);
                foreach ($selectedFacilities as $requiredFac) {
                    if (!in_array($requiredFac, $placeFacilities, true)) {
                        return false;
                    }
                }
            }

            if ($onlyVerified50 && (int) $place->verified_pct < 50) {
                return false;
            }

            return true;
        })->values();

        $sorted = match ($sort) {
            'wifi', 'wifi_desc' => $filtered->sortByDesc('wifi_score')->values(),
            'verified' => $filtered->sortByDesc('verified_pct')->values(),
            'price' => $filtered->sortBy('avg_price')->values(),
            default => $filtered->sortByDesc('overall_score')->values(),
        };

        $perPage = 9;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pageItems = $sorted->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $places = new LengthAwarePaginator(
            $pageItems,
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
            'totalPlacesCount' => $totalPlacesCount,
            'categories' => $categories,
            'areas' => $areas,
            'allFacilities' => $allFacilities,
            'q' => $q,
            'area' => $area,
            'selectedCategories' => $selectedCategories,
            'minWifi' => $minWifi,
            'minTaste' => $minTaste,
            'minAmbience' => $minAmbience,
            'priceTier' => $priceTier,
            'selectedFacilities' => $selectedFacilities,
            'onlyVerified50' => $onlyVerified50,
            'sort' => $sort,
            'displayMode' => $displayMode,
        ]);
    }

    public function show(int|string $id): View
    {
        $query = DB::table('places')
            ->join('categories', 'places.category_id', '=', 'categories.id')
            ->select(
                'places.*',
                'categories.name as category_name',
                'categories.slug as category_slug'
            );

        $placeRow = is_numeric($id)
            ? $query->where('places.id', (int) $id)->first()
            : $query->where('places.slug', (string) $id)->first();

        abort_if(!$placeRow, 404);

        $scoreStats = $this->getPlaceScoreStats(collect([$placeRow->id]));
        $mediaPreview = $this->getPlaceMediaPreview(collect([$placeRow->id]));
        $place = $this->hydratePlaceRecord(
            $placeRow,
            $scoreStats->get($placeRow->id),
            $mediaPreview->get($placeRow->id)
        );

        $reviews = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->leftJoin('multi_criteria_scores', 'reviews.id', '=', 'multi_criteria_scores.review_id')
            ->where('reviews.place_id', $placeRow->id)
            ->whereNull('reviews.deleted_at')
            ->select(
                'reviews.*',
                'users.name as reviewer_name',
                'users.role as reviewer_role',
                'multi_criteria_scores.taste_score',
                'multi_criteria_scores.ambience_score',
                'multi_criteria_scores.wifi_socket_score',
                'multi_criteria_scores.price_value_score'
            )
            ->orderByDesc('reviews.created_at')
            ->get();

        $isBookmarked = false;
        if (Auth::check()) {
            $isBookmarked = DB::table('bookmarks')
                ->where('user_id', Auth::id())
                ->where('place_id', $placeRow->id)
                ->exists();
        }

        return view('places.show', [
            'place' => $place,
            'reviews' => $reviews,
            'isBookmarked' => $isBookmarked,
        ]);
    }

    private function normalizeStringArray(mixed $raw): array
    {
        if (!is_array($raw)) {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map(fn($item) => is_scalar($item) ? trim((string) $item) : '', $raw),
            fn($val) => $val !== ''
        )));
    }

    private function getPlaceScoreStats(Collection $placeIds): Collection
    {
        if ($placeIds->isEmpty()) {
            return collect();
        }

        return DB::table('reviews')
            ->leftJoin('multi_criteria_scores', 'reviews.id', '=', 'multi_criteria_scores.review_id')
            ->whereIn('reviews.place_id', $placeIds->all())
            ->whereNull('reviews.deleted_at')
            ->select(
                'reviews.place_id',
                DB::raw('COUNT(reviews.id) as review_count'),
                DB::raw("SUM(CASE WHEN reviews.status = 'verified' THEN 1 ELSE 0 END) as verified_count"),
                DB::raw('AVG(COALESCE(multi_criteria_scores.taste_score, reviews.overall_rating)) as avg_taste'),
                DB::raw('AVG(COALESCE(multi_criteria_scores.ambience_score, reviews.overall_rating)) as avg_ambience'),
                DB::raw('AVG(COALESCE(multi_criteria_scores.wifi_socket_score, reviews.overall_rating)) as avg_wifi'),
                DB::raw('AVG(COALESCE(multi_criteria_scores.price_value_score, reviews.overall_rating)) as avg_value'),
                DB::raw('AVG(reviews.overall_rating) as avg_review_rating')
            )
            ->groupBy('reviews.place_id')
            ->get()
            ->keyBy('place_id');
    }

    private function getPlaceMediaPreview(Collection $placeIds): Collection
    {
        if ($placeIds->isEmpty()) {
            return collect();
        }

        return DB::table('review_media')
            ->join('reviews', 'review_media.review_id', '=', 'reviews.id')
            ->whereIn('reviews.place_id', $placeIds->all())
            ->whereNull('reviews.deleted_at')
            ->where('review_media.media_type', 'place_photo')
            ->select('reviews.place_id', 'review_media.file_path')
            ->orderBy('review_media.id')
            ->get()
            ->groupBy('place_id')
            ->map(fn($rows) => $rows->first()?->file_path);
    }

    private function hydratePlaceRecord(object $place, ?object $stat, ?string $fallbackPhoto): object
    {
        $reviewCount = $stat ? (int) $stat->review_count : (int) ($place->total_reviews ?? 0);
        $verifiedCount = $stat ? (int) $stat->verified_count : 0;
        $verifiedPct = $reviewCount > 0 ? (int) round(($verifiedCount / $reviewCount) * 100) : 0;

        $tasteScore = $stat && $stat->avg_taste !== null ? round((float) $stat->avg_taste, 2) : 0.0;
        $ambienceScore = $stat && $stat->avg_ambience !== null ? round((float) $stat->avg_ambience, 2) : 0.0;
        $wifiScore = $stat && $stat->avg_wifi !== null ? round((float) $stat->avg_wifi, 2) : 0.0;
        $valueScore = $stat && $stat->avg_value !== null ? round((float) $stat->avg_value, 2) : 0.0;

        $overallScore = (float) ($place->avg_total_score ?? 0) > 0
            ? (float) $place->avg_total_score
            : ((float) ($place->avg_rating ?? 0) > 0
                ? (float) $place->avg_rating
                : ($stat && $stat->avg_review_rating !== null ? round((float) $stat->avg_review_rating, 2) : 0.0));

        $decodedFacilities = [];
        if (!empty($place->facilities)) {
            $tmpFac = json_decode((string) $place->facilities, true);
            if (is_array($tmpFac)) {
                $decodedFacilities = $this->normalizeStringArray($tmpFac);
            }
        }

        $decodedGallery = [];
        if (!empty($place->gallery)) {
            $tmpGallery = json_decode((string) $place->gallery, true);
            if (is_array($tmpGallery)) {
                $decodedGallery = $this->normalizeStringArray($tmpGallery);
            }
        }

        $priceRangeRaw = trim((string) ($place->price_range ?? ''));
        $priceTierKey = 'mid';
        $avgPriceNum = 40000;

        if ($priceRangeRaw !== '' && preg_match('/(\d+)/', $priceRangeRaw, $match)) {
            $firstNum = (int) $match[1];
            $avgPriceNum = $firstNum < 1000 ? $firstNum * 1000 : $firstNum;
        }

        if ($avgPriceNum < 35000) {
            $priceTierKey = 'low';
        } elseif ($avgPriceNum > 55000) {
            $priceTierKey = 'high';
        }

        $place->category = (object) [
            'id' => $place->category_id,
            'name' => $place->category_name,
            'slug' => $place->category_slug,
        ];
        $place->area = (string) ($place->city ?? 'Bandung');
        $place->price_label = $priceRangeRaw !== '' ? $priceRangeRaw : 'Rp 25k - 50k';
        $place->price_tier = $priceTierKey;
        $place->avg_price = $avgPriceNum;
        $place->facilities = $decodedFacilities;
        $place->gallery_items = $decodedGallery;
        $place->overall_score = $overallScore;
        $place->taste_score = $tasteScore;
        $place->ambience_score = $ambienceScore;
        $place->wifi_score = $wifiScore;
        $place->value_score = $valueScore;
        $place->verified_pct = $verifiedPct;
        $place->total_reviews = $reviewCount;
        $place->image_url = !empty($place->cover_image)
            ? (string) $place->cover_image
            : ($decodedGallery[0] ?? $fallbackPhoto);

        return $place;
    }
}
