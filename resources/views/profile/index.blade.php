@extends('layouts.app')

@section('title', 'Profil Saya & Riwayat Ulasan - RatingLy')

@section('content')
<div class="space-y-6">
    <!-- Kartu Profil Pengguna -->
    <div class="rounded-2xl surface-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF] uppercase">
                {{ $user->role ?? 'member' }}
            </span>
            <h1 class="text-2xl font-bold text-white mt-2">{{ $user->name }}</h1>
            <p class="text-sm text-slate-400">{{ $user->email }}</p>
        </div>

        <div class="flex gap-6 text-center">
            <div>
                <div class="text-xl font-extrabold text-white">{{ $reviews->count() }}</div>
                <div class="text-xs text-slate-400">Ulasan</div>
            </div>
            <div>
                <div class="text-xl font-extrabold text-white">{{ $bookmarksCount }}</div>
                <div class="text-xs text-slate-400">Favorit</div>
            </div>
            <div>
                <div class="text-xl font-extrabold text-white">{{ $upvotesGivenCount }}</div>
                <div class="text-xs text-slate-400">Upvote</div>
            </div>
        </div>
    </div>

    <!-- Riwayat Ulasan yang Pernah Ditulis -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-white">Riwayat Ulasan Saya</h2>

        @forelse($reviews as $review)
            <div class="rounded-2xl surface-card p-5 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <a href="{{ route('places.show', $review->place->slug ?? '') }}"
                       class="text-base font-bold text-white hover:text-[#438BFF]">
                        {{ $review->place->name ?? 'Tempat Kuliner' }}
                    </a>

                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-slate-800 text-slate-300">
                            Status: {{ $review->verification_status ?? 'unverified' }}
                        </span>
                        <span class="text-sm font-bold text-amber-400">
                            &#9733; {{ number_format((float) $review->overall_rating, 1) }}
                        </span>
                    </div>
                </div>

                <p class="text-sm text-slate-300">{{ $review->content }}</p>

                <div class="flex items-center justify-between pt-2 text-xs text-slate-400">
                    <span>{{ $review->created_at?->format('d M Y') }}</span>
                    <span>{{ $review->upvotes_count }} Helpful</span>
                </div>
            </div>
        @empty
            <div class="rounded-2xl surface-card p-6 text-sm text-slate-400">
                Anda belum pernah menulis ulasan.
            </div>
        @endforelse
    </div>
</div>
@endsection