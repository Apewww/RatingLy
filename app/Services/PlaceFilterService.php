<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PlaceFilterService
{
    public function filterCollection(Collection $places, array $filters): Collection
    {
        return $places->filter(function ($place) use ($filters): bool {
            if (! empty($filters['q'])) {
                $keyword = mb_strtolower(trim((string) $filters['q']));
                $name = mb_strtolower((string) ($place->name ?? ''));
                $address = mb_strtolower((string) ($place->address ?? ''));
                $city = mb_strtolower((string) ($place->city ?? ''));

                if (! str_contains($name, $keyword) && ! str_contains($address, $keyword) && ! str_contains($city, $keyword)) {
                    return false;
                }
            }

            if (! empty($filters['area'])) {
                if (mb_strtolower((string) ($place->city ?? '')) !== mb_strtolower((string) $filters['area'])) {
                    return false;
                }
            }

            if (! empty($filters['category'])) {
                $catFilter = (string) $filters['category'];
                $catId = (string) ($place->category_id ?? '');
                $catSlug = (string) ($place->category->slug ?? '');

                if ($catFilter !== $catId && $catFilter !== $catSlug) {
                    return false;
                }
            }

            if (! empty($filters['price_range'])) {
                if ((string) ($place->price_range ?? '') !== (string) $filters['price_range']) {
                    return false;
                }
            }

            if (isset($filters['min_wifi']) && $filters['min_wifi'] !== '' && (float) $filters['min_wifi'] > 0) {
                if ((float) ($place->avg_wifi_socket_score ?? 0) < (float) $filters['min_wifi']) {
                    return false;
                }
            }

            if (isset($filters['min_taste']) && $filters['min_taste'] !== '' && (float) $filters['min_taste'] > 0) {
                if ((float) ($place->avg_taste_score ?? 0) < (float) $filters['min_taste']) {
                    return false;
                }
            }

            if (isset($filters['min_ambience']) && $filters['min_ambience'] !== '' && (float) $filters['min_ambience'] > 0) {
                if ((float) ($place->avg_ambience_score ?? 0) < (float) $filters['min_ambience']) {
                    return false;
                }
            }

            if (isset($filters['min_score']) && $filters['min_score'] !== '' && (float) $filters['min_score'] > 0) {
                if ((float) ($place->avg_total_score ?? $place->avg_rating ?? 0) < (float) $filters['min_score']) {
                    return false;
                }
            }

            if (! empty($filters['only_verified'])) {
                if ((int) ($place->verified_pct ?? 0) < 50) {
                    return false;
                }
            }

            return true;
        });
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
        return $query;
    }

    public function sortByCriteria(Builder $query, string $criteria): Builder
    {
        return $query;
    }
}
