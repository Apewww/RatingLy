<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PlaceFilterService
{
    public function filterCollection(Collection $places, array $filters): Collection
    {
        return $places->filter(function ($place) use ($filters): bool {
            if (!empty($filters['q'])) {
                $keyword = mb_strtolower(trim((string) $filters['q']));
                $name = mb_strtolower((string) ($place->name ?? ''));
                $address = mb_strtolower((string) ($place->address ?? ''));

                if (!str_contains($name, $keyword) && !str_contains($address, $keyword)) {
                    return false;
                }
            }

            if (!empty($filters['category'])) {
                $catFilter = (string) $filters['category'];
                $catId = (string) ($place->category_id ?? '');
                $catSlug = (string) ($place->category->slug ?? '');

                if ($catFilter !== $catId && $catFilter !== $catSlug) {
                    return false;
                }
            }

            if (!empty($filters['price_range'])) {
                if ((string) ($place->price_range ?? '') !== (string) $filters['price_range']) {
                    return false;
                }
            }

            if (isset($filters['min_wifi']) && $filters['min_wifi'] !== '' && (float) $filters['min_wifi'] > 0) {
                if ((float) ($place->avg_wifi_socket_score ?? 0) < (float) $filters['min_wifi']) {
                    return false;
                }
            }

            if (isset($filters['min_score']) && $filters['min_score'] !== '' && (float) $filters['min_score'] > 0) {
                if ((float) ($place->avg_total_score ?? 0) < (float) $filters['min_score']) {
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