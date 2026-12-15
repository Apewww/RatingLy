<?php

namespace App\Models;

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
}