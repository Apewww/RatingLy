@props(['review'])

@php
    $reviewId = $review->id ?? 0;
    $initialCount = (int) ($review->upvotes_count ?? ($review->upvotes ? $review->upvotes->count() : 0));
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
        <button
            type="button"
            @click="toggle()"
            :disabled="loading"
            :class="active ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:text-[#09090B] hover:bg-[#F4F4F5]'"
            class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md border text-xs transition-colors cursor-pointer disabled:opacity-50"
        >
            <i data-lucide="thumbs-up" class="w-3.5 h-3.5"></i>
            <span>Helpful</span>
            <span class="font-mono-tabular">(<span x-text="count">{{ $initialCount }}</span>)</span>
        </button>
    </div>
@else
    <a
        href="{{ \Illuminate\Support\Facades\Route::has('login') ? route('login') : '#' }}"
        class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md bg-white text-[#52525B] border border-[#E4E4E7] hover:text-[#09090B] hover:bg-[#F4F4F5] text-xs transition-colors"
    >
        <i data-lucide="thumbs-up" class="w-3.5 h-3.5"></i>
        <span>Helpful</span>
        <span class="font-mono-tabular">({{ $initialCount }})</span>
    </a>
@endif
