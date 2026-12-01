<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class PlaceFilterService
{
    public function apply(Builder $query, array $filters): Builder
    {
        if (!empty($filters['q'])) {
            $keyword = trim((string) $filters['q']);
            $query->where(function (Builder $q) use ($keyword): void {
                $q->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('address', 'like', '%' . $keyword . '%');
            });
        }

        if (!empty($filters['category'])) {
            $categoryFilter = $filters['category'];
            $query->where(function (Builder $q) use ($categoryFilter): void {
                if (is_numeric($categoryFilter)) {
                    $q->where('category_id', (int) $categoryFilter);
                } else {
                    $q->whereHas('category', function (Builder $catQuery) use ($categoryFilter): void {
                        $catQuery->where('slug', $categoryFilter)
                            ->orWhere('name', $categoryFilter);
                    });
                }
            });
        }

        if (!empty($filters['price_range'])) {
            $query->where('price_range', (string) $filters['price_range']);
        }

        if (isset($filters['min_wifi']) && $filters['min_wifi'] !== '' && (float) $filters['min_wifi'] > 0) {
            $minWifi = (float) $filters['min_wifi'];
            $query->whereHas('reviews', function (Builder $reviewQuery) use ($minWifi): void {
                $reviewQuery->where('wifi_socket_score', '>=', $minWifi);
            });
        }

        if (isset($filters['min_score']) && $filters['min_score'] !== '' && (float) $filters['min_score'] > 0) {
            $minScore = (float) $filters['min_score'];
            $query->where('avg_total_score', '>=', $minScore);
        }

        return $query;
    }

    public function sortByCriteria(Builder $query, string $criteria): Builder
    {
        return match ($criteria) {
            'wifi_desc' => $query->orderByDesc('avg_wifi_socket_score')->orderByDesc('avg_total_score'),
            'taste_desc' => $query->orderByDesc('avg_taste_score')->orderByDesc('avg_total_score'),
            'latest' => $query->latest(),
            default => $query->orderByDesc('avg_total_score')->latest(),
        };
    }
}