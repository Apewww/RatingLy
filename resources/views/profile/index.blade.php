@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- User Profile Header Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-700 font-bold text-xl shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-lg font-bold text-slate-900">{{ $user->name }}</h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Role: {{ $user->role }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</p>
            </div>
        </div>

        <a href="{{ route('bookmarks.index') }}"
           class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 rounded-xl text-xs font-semibold transition-colors self-start sm:self-auto">
            Lihat Tempat Favorit ({{ $bookmarksCount }})
        </a>
    </div>

    <!-- 3 Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Total Ulasan Ditulis</p>
            <p class="font-mono-score text-2xl font-bold text-slate-900 mt-2">{{ $reviews->count() }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Tempat Favorit Disimpan</p>
            <p class="font-mono-score text-2xl font-bold text-indigo-700 mt-2">{{ $bookmarksCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Upvote Helpful Diberikan</p>
            <p class="font-mono-score text-2xl font-bold text-emerald-700 mt-2">{{ $upvotesGivenCount }}</p>
        </div>
    </div>

    <!-- User Review History -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Riwayat Ulasan Saya ({{ $reviews->count() }})</h2>
            <a href="{{ route('places.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Jelajahi Tempat</a>
        </div>

        <div class="space-y-4">
            @forelse($reviews as $review)
                <article class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <a href="{{ route('places.show', $review->place_id) }}" class="text-sm font-bold text-slate-900 hover:text-indigo-600">
                                {{ $review->place->name ?? 'Tempat Kuliner' }}
                            </a>
                            <p class="text-xs text-slate-400">
                                {{ $review->place->category->name ?? 'Kuliner' }} &bull; {{ $review->created_at?->diffForHumans() }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="font-mono-score px-2.5 py-0.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                Skor {{ number_format($review->overall_rating, 1) }}
                            </span>
                            @if($review->status === 'verified')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Verified (1.5x)
                                </span>
                            @elseif($review->status === 'pending')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Pending
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                    Unverified (1.0x)
                                </span>
                            @endif
                        </div>
                    </div>

                    <p class="text-xs text-slate-700 leading-relaxed">"{{ $review->content }}"</p>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-200/70 text-xs">
                        <span class="text-slate-500">Helpful: <strong class="font-mono-score text-slate-700">{{ $review->upvotes_count }}</strong></span>
                        <div class="flex items-center gap-2">
                            @if($review->status === 'unverified')
                                <a href="{{ route('reviews.receipt', $review) }}" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">
                                    Upload Struk
                                </a>
                            @endif
                            <a href="{{ route('reviews.edit', $review) }}" class="px-2.5 py-1 rounded-lg bg-white text-slate-700 border border-slate-200 font-semibold">
                                Ubah Ulasan
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="p-8 text-center text-xs text-slate-500 border border-dashed border-slate-200 rounded-xl">
                    Anda belum menulis ulasan apa pun.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
