<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class PlaceFilterService
{
    public function __construct(
        private readonly RatingCalculationService $ratingService
    ) {}

    public function buildHomeData(): array
    {
        $popularPlaces = $this->enrichPlaces(
            Place::with(['category', 'reviews.criteriaScore'])->orderByDesc('avg_rating')->take(6)->get()
        );
        $totalReviews = Review::whereIn('status', ['verified', 'unverified'])->count();
        $verifiedCount = Review::verified()->count();

        return [
            'categories' => Category::withCount('places')->get(),
            'popularPlaces' => $popularPlaces,
            'recentVerifiedReviews' => Review::with(['user', 'place'])->verified()->latest()->take(3)->get(),
            'areas' => Place::query()->selectRaw('city, count(*) as count')->groupBy('city')->orderByDesc('count')->get(),
            'totals' => [
                'totalPlaces' => Place::count(),
                'totalReviews' => $totalReviews,
                'verifiedCount' => $verifiedCount,
                'verifiedPct' => $totalReviews > 0 ? (int) round(($verifiedCount / $totalReviews) * 100) : 0,
            ],
            'bookmarkedIds' => Auth::check() ? Auth::user()->bookmarks()->pluck('place_id')->toArray() : [],
        ];
    }

    public function buildCatalogData(Request $request, int $perPage = 12): array
    {
        $allPlaces = $this->enrichPlaces(Place::with(['category', 'reviews.criteriaScore'])->get());
        $filters = $request->only([
            'q', 'area', 'category', 'price_range', 'facilities',
            'min_wifi', 'min_taste', 'min_ambience', 'min_score', 'only_verified',
        ]);
        $displayMode = (string) $request->input('view', 'grid');
        $sorted = $this->sortCollection($this->filterCollection($allPlaces, $filters), (string) $request->input('sort', 'score_desc'))->values();

        return array_merge($this->extractCatalogOptions($allPlaces), [
            'places' => $this->paginateCollection($sorted, $perPage, $request),
            'categories' => Category::withCount('places')->get(),
            'bookmarkedIds' => Auth::check() ? Auth::user()->bookmarks()->pluck('place_id')->toArray() : [],
            'displayMode' => in_array($displayMode, ['grid', 'table'], true) ? $displayMode : 'grid',
            'totalPlacesCount' => $allPlaces->count(),
        ]);
    }

    public function enrichPlaces(Collection $places): Collection
    {
        return $places->map(function (Place $place): Place {
            $active = $place->reviews->whereIn('status', ['verified', 'unverified']);
            $verified = $active->where('status', 'verified')->count();
            $total = $active->count();
            $metrics = $this->ratingService->computeWeightedMetrics($active);

            $place->setAttribute('avg_total_score', $total > 0 ? $metrics['overall'] : (float) ($place->avg_rating ?: $place->avg_total_score ?: 0));
            $place->setAttribute('avg_taste_score', $metrics['criteria']['taste']);
            $place->setAttribute('avg_ambience_score', $metrics['criteria']['ambience']);
            $place->setAttribute('avg_wifi_socket_score', $metrics['criteria']['wifi_socket']);
            $place->setAttribute('avg_price_value_score', $metrics['criteria']['price_value']);
            $place->setAttribute('verified_count', $verified);
            $place->setAttribute('verified_pct', $total > 0 ? (int) round(($verified / $total) * 100) : 0);

            return $place;
        });
    }

    public function filterCollection(Collection $places, array $filters): Collection
    {
        return $places->filter(fn (Place $place): bool => $this->matchesAttributeFilters($place, $filters)
            && $this->matchesThresholdFilters($place, $filters)
            && $this->matchesFacilities($place, (array) ($filters['facilities'] ?? [])));
    }

    public function sortCollection(Collection $places, string $criteria): Collection
    {
        return match ($criteria) {
            'wifi_desc' => $places->sortByDesc('avg_wifi_socket_score'),
            'taste_desc' => $places->sortByDesc('avg_taste_score'),
            'verified_desc' => $places->sortByDesc('verified_count'),
            'latest' => $places->sortByDesc('created_at'),
            default => $places->sortByDesc('avg_total_score'),
        };
    }

    public function apply(Builder $query, array $filters): Builder
    {
        $query->when(! empty($filters['q']), function (Builder $builder) use ($filters): void {
            $keyword = '%'.trim((string) $filters['q']).'%';
            $builder->where(fn (Builder $q) => $q->where('name', 'like', $keyword)->orWhere('address', 'like', $keyword)->orWhere('city', 'like', $keyword));
        });
        $query->when(! empty($filters['area']), fn (Builder $b) => $b->where('city', $filters['area']));
        $query->when(! empty($filters['category']), fn (Builder $b) => $b->where('category_id', $filters['category']));
        $query->when(! empty($filters['price_range']), fn (Builder $b) => $b->where('price_range', $filters['price_range']));

        foreach (array_filter((array) ($filters['facilities'] ?? [])) as $facility) {
            $query->whereJsonContains('facilities', (string) $facility);
        }

        return $query;
    }

    public function sortByCriteria(Builder $query, string $criteria): Builder
    {
        return $criteria === 'latest' ? $query->latest() : $query->orderByDesc('avg_rating');
    }

    private function extractCatalogOptions(Collection $places): array
    {
        $facilities = $places->pluck('facilities')->filter(fn ($items) => is_array($items))
            ->flatten()->filter(fn ($item) => is_string($item) && trim($item) !== '')->unique()->sort()->values();

        return [
            'areas' => $places->pluck('city')->filter()->unique()->sort()->values(),
            'priceRanges' => $places->pluck('price_range')->filter()->unique()->sort()->values(),
            'availableFacilities' => $facilities,
        ];
    }

    private function paginateCollection(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $items->slice(($page - 1) * $perPage, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    private function matchesAttributeFilters(Place $place, array $filters): bool
    {
        $keyword = mb_strtolower(trim((string) ($filters['q'] ?? '')));
        if ($keyword !== '' && ! str_contains(mb_strtolower("{$place->name} {$place->address} {$place->city}"), $keyword)) {
            return false;
        }
        if (! empty($filters['area']) && mb_strtolower((string) $place->city) !== mb_strtolower((string) $filters['area'])) {
            return false;
        }
        $catFilter = (string) ($filters['category'] ?? '');
        if ($catFilter !== '' && $catFilter !== (string) $place->category_id && $catFilter !== (string) ($place->category->slug ?? '')) {
            return false;
        }

        return empty($filters['price_range']) || (string) $place->price_range === (string) $filters['price_range'];
    }

    private function matchesThresholdFilters(Place $place, array $filters): bool
    {
        $thresholds = [
            'min_wifi' => (float) ($place->avg_wifi_socket_score ?? 0),
            'min_taste' => (float) ($place->avg_taste_score ?? 0),
            'min_ambience' => (float) ($place->avg_ambience_score ?? 0),
            'min_score' => (float) ($place->avg_total_score ?? $place->avg_rating ?? 0),
        ];
        foreach ($thresholds as $key => $actual) {
            if ((float) ($filters[$key] ?? 0) > 0 && $actual < (float) $filters[$key]) {
                return false;
            }
        }

        return empty($filters['only_verified']) || (int) ($place->verified_pct ?? 0) >= 50;
    }

    private function matchesFacilities(Place $place, array $facilities): bool
    {
        $required = array_values(array_filter(array_map('strval', $facilities)));
        if ($required === []) {
            return true;
        }

        return array_diff($required, array_map('strval', is_array($place->facilities) ? $place->facilities : [])) === [];
    }
}
