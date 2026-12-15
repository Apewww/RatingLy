<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'place_id',
        'content',
        'overall_rating',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    protected $casts = [
        'overall_rating' => 'decimal:1',
        'verified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function criteriaScore(): HasOne
    {
        return $this->hasOne(MultiCriteriaScore::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(ReviewMedia::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function upvotes(): HasMany
    {
        return $this->hasMany(Upvote::class);
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(ReviewMedia::class)->where('media_type', 'receipt');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }

    public function isUnverified(): bool
    {
        return $this->status === 'unverified';
    }

    public function hasReceipt(): bool
    {
        return $this->receipt()->exists();
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('status', 'verified');
    }

    public function scopeUnverified(Builder $query): Builder
    {
        return $query->where('status', 'unverified');
    }

    public function scopeWithReceipt(Builder $query): Builder
    {
        return $query->whereHas('media', function ($q) {
            $q->where('media_type', 'receipt');
        });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $keyword = trim((string) $term);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('content', 'like', "%{$keyword}%")
                ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$keyword}%"))
                ->orWhereHas('place', fn (Builder $p) => $p->where('name', 'like', "%{$keyword}%"));
        });
    }
}
