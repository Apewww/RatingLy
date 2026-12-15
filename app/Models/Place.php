<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'address',
        'city',
        'description',
        'latitude',
        'longitude',
        'google_maps_url',
        'price_range',
        'cover_image',
        'gallery',
        'facilities',
        'operational_hours',
        'phone',
        'avg_rating',
        'avg_total_score',
        'total_reviews',
    ];

    protected $casts = [
        'gallery' => 'array',
        'facilities' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'avg_rating' => 'decimal:2',
        'avg_total_score' => 'decimal:2',
        'total_reviews' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeCategory(Builder $query, mixed $categoryId): Builder
    {
        return filled($categoryId)
            ? $query->where('category_id', (int) $categoryId)
            : $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $keyword = trim((string) $term);
        if ($keyword === '') {
            return $query;
        }

        $like = "%{$keyword}%";

        return $query->where(fn (Builder $q) => $q
            ->where('name', 'like', $like)
            ->orWhere('address', 'like', $like)
            ->orWhere('city', 'like', $like));
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        if ($field !== null) {
            return $this->where($field, $value)->first();
        }

        if (ctype_digit((string) $value)) {
            return $this->where('id', (int) $value)->first()
                ?? $this->where('slug', (string) $value)->first();
        }

        return $this->where('slug', (string) $value)->first();
    }

    public static function resolveImageUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        $normalized = ltrim($path, '/');

        return str_starts_with($normalized, 'images/')
            ? asset($normalized)
            : asset('storage/'.$normalized);
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        return self::resolveImageUrl($this->cover_image);
    }

    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery ?? [])
            ->map(fn ($photo): ?string => self::resolveImageUrl(is_string($photo) ? $photo : null))
            ->filter()
            ->values()
            ->all();
    }

    public function getMapsUrlAttribute(): ?string
    {
        if (filled($this->google_maps_url)) {
            return $this->google_maps_url;
        }

        if (filled($this->latitude) && filled($this->longitude)) {
            return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
        }

        return null;
    }
}
