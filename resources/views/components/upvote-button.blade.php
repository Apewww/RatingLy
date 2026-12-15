@props(['review'])

@php
    $reviewId = $review->id ?? 0;
    $initialCount = (int) ($review->upvotes_count ?? 0);
    $initialActive = auth()->check() && isset($review->upvotes) && method_exists($review->upvotes, 'contains')
        ? $review->upvotes->contains('user_id', auth()->id())
        : false;
    $upvoteUrl = ($reviewId > 0 && \Illuminate\Support\Facades\Route::has('reviews.upvote'))
        ? route('reviews.upvote', $reviewId)
        : '#';
@endphp

@if(auth()->check() && $upvoteUrl !== '#')
    <div x-data="{
        active: {{ $initialActive ? 'true' : 'false' }},
        count: {{ $initialCount }},
        loading: false,
        async toggle() {
            if (this.loading) return;
            this.loading = true;
            try {
                const res = await fetch('{{ $upvoteUrl }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                    }
                });
                if (res.ok) {
                    const data = await res.json();
                    this.active = Boolean(data.active);
                    this.count = Number(data.count ?? this.count);
                }
            } finally {
                this.loading = false;
            }
        }
    }">
        <button type="button" @click="toggle()" :disabled="loading"
                :class="active ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-semibold transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
            </svg>
            <span>Helpful (<span class="font-mono-score" x-text="count"></span>)</span>
        </button>
    </div>
@else
    <a href="{{ \Illuminate\Support\Facades\Route::has('login') ? route('login') : '#' }}"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
        </svg>
        <span>Helpful ({{ $initialCount }})</span>
    </a>
@endif
