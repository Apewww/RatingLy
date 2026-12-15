<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'review_id',
        'user_id',
        'reason',
        'status',
        'action_taken',
        'moderated_by',
        'moderated_at',
    ];

    protected $casts = [
        'moderated_at' => 'datetime',
    ];

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class)->withTrashed();
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $keyword = trim((string) $term);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('reason', 'like', "%{$keyword}%")
                ->orWhere('action_taken', 'like', "%{$keyword}%")
                ->orWhereHas('reporter', fn (Builder $u) => $u->where(function (Builder $sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                }))
                ->orWhereHas('review', fn (Builder $r) => $r->withTrashed()->where(function (Builder $sub) use ($keyword) {
                    $sub->where('content', 'like', "%{$keyword}%")
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$keyword}%"))
                        ->orWhereHas('place', fn (Builder $p) => $p->where('name', 'like', "%{$keyword}%"));
                }));
        });
    }
}
